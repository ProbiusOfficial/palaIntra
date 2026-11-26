#!/usr/bin/env python3
"""Drupal 8.5.0 sqlite 自动安装（setup-time 工具，非题目文件）
通用向导状态机：解析每一步表单 → 填字段 → 提交，直到完成。"""
import re
import sys
import time
import urllib.parse
import urllib.request
import http.cookiejar

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8086"

cj = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
opener.addheaders = [("User-Agent", "Mozilla/5.0 (install-bot)")]
urllib.request.install_opener(opener)


def get(path):
    req = urllib.request.Request(BASE + path)
    r = opener.open(req, timeout=20)
    return r.geturl(), r.read().decode(errors="replace")


def form_fields(html, action=None):
    """提取第一个(或指定 action)表单的全部字段默认值"""
    forms = re.findall(r"<form[^>]*>.*?</form>", html, re.S)
    form = None
    for f in forms:
        if action is None or action in f:
            form = f
            break
    if form is None:
        return None, None
    a = re.search(r'<form[^>]*action="([^"]*)"', form)
    action_url = a.group(1).replace("&amp;", "&") if a else "/core/install.php"
    fields = {}
    # hidden / text / 其他 input
    for m in re.finditer(r"<input([^>]*)>", form):
        tag = m.group(1)
        nm = re.search(r'name="([^"]*)"', tag)
        if not nm:
            continue
        name = nm.group(1)
        typ = re.search(r'type="([^"]*)"', tag)
        typ = typ.group(1) if typ else "text"
        if typ in ("submit", "image"):
            continue
        val = re.search(r'value="([^"]*)"', tag)
        checked = re.search(r"checked", tag)
        if typ == "checkbox" and not checked:
            continue
        if typ == "radio":
            if not checked:
                fields.setdefault(name, val.group(1) if val else "")
            continue
        fields[name] = val.group(1) if val else ""
    # select 默认选中项
    for m in re.finditer(r"<select[^>]*name=\"([^\"]*)\"[^>]*>(.*?)</select>", form, re.S):
        name, body = m.group(1), m.group(2)
        sel = re.search(r'<option[^>]*selected[^>]*value="([^"]*)"', body) or \
              re.search(r'<option[^>]*value="([^"]*)"[^>]*selected', body) or \
              re.search(r'<option[^>]*value="([^"]*)"', body)
        if sel:
            fields[name] = sel.group(1)
    return action_url, fields


def submit(action_url, fields):
    body = urllib.parse.urlencode(fields).encode()
    path = action_url if action_url.startswith("/") else "/" + action_url
    req = urllib.request.Request(BASE + path, data=body,
                                 headers={"Content-Type": "application/x-www-form-urlencoded"})
    r = opener.open(req, timeout=120)
    return r.geturl(), r.read().decode(errors="replace")


def decide_step(action_url, fields):
    joined = action_url + " || " + " ".join(fields.keys())
    if "langcode" in fields:
        fields["langcode"] = "en"
        return "语言"
    if "profile" in fields:
        fields["profile"] = "standard"
        return "profile"
    if "driver" in fields:
        fields["driver"] = "sqlite"
        fields["sqlite[database]"] = "sites/default/files/.ht.sqlite"
        fields["sqlite[username]"] = ""
        fields["sqlite[password]"] = ""
        fields["advanced_options"] = "0"
        return "数据库(sqlite)"
    if "site_name" in fields:
        fields.update({
            "site_name": "离岛开发者社区",
            "site_mail": "dev@lidao.example",
            "account[name]": "admin",
            "account[mail]": "admin@lidao.example",
            "account[pass][pass1]": "Comm@2026",
            "account[pass][pass2]": "Comm@2026",
            "date_default_timezone": "Asia/Shanghai",
            "enable_update_status_module": "1",
            "enable_update_status_emails": "0",
        })
        return "站点配置"
    if "email" in fields and "update" in joined.lower():
        fields["update_status_module[1]"] = "1"
        fields["update_status_emails[1]"] = ""
        return "更新通知"
    return None


def run():
    path = "/core/install.php"
    seen = set()
    for i in range(30):
        try:
            url, html = get(path)
        except Exception as e:
            print("get err:", e)
            time.sleep(3)
            continue
        if "Congratulations" in html:
            print("[DONE] Drupal 已安装")
            return True
        action, fields = form_fields(html)
        if not fields:
            print("[i] no form on page:", url[:80])
            time.sleep(3)
            path = url.replace(BASE, "") or "/core/install.php"
            continue
        step = decide_step(action, fields)
        key = action + "|" + ",".join(sorted(fields))
        print(f"[step {i}] {step or 'repeat'} -> {action[:60]} ({len(fields)} fields)")
        try:
            url, html = submit(action, fields)
        except urllib.error.HTTPError as e:
            print("  submit HTTP", e.code)
            html = e.read().decode(errors="replace")
        time.sleep(2)
        path = url.replace(BASE, "") or "/core/install.php"
        if step is None and key in seen:
            # 原地打转：可能已在安装任务页，继续等
            time.sleep(5)
        seen.add(key)
    return False


if __name__ == "__main__":
    ok = run()
    sys.exit(0 if ok else 1)
