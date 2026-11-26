#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""ResumeKit v1.2 - 离岛科技 2026 校园招聘站"""
import os
from flask import Flask, request, render_template_string, render_template, abort

app = Flask(__name__)

TPL_PATH = os.path.join(os.path.dirname(__file__), 'templates', 'resume.tpl')
TEMPLATE = open(TPL_PATH, encoding='utf-8').read()

JOBS = [
    {
        'id': 1, 'title': '安全服务工程师（渗透方向）', 'city': '合肥', 'salary': '8K-15K',
        'dept': '安全服务部', 'type': '全职',
        'duty': ['负责授权范围内的渗透测试与红队评估项目实施', '独立完成 Web 应用与内网渗透测试并输出报告',
                 '协助客户完成漏洞整改复测与安全加固', '参与攻防演练，跟踪最新漏洞与攻防技术'],
        'req': ['计算机相关专业，2 年以上安全服务经验', '熟悉 OWASP Top10 常见漏洞原理与利用',
                '熟练使用 Burp Suite、Nmap、Cobalt Strike 等工具', '有 OSCP/CISP-PTE 证书或 HVV 攻防经验者优先'],
    },
    {
        'id': 2, 'title': '安全运营工程师（SOC）', 'city': '合肥', 'salary': '7K-12K',
        'dept': '安全服务部', 'type': '全职',
        'duty': ['负责安全运营中心 7×24 告警监测与分析研判', '参与安全事件的应急响应与溯源取证',
                 '编写运营报告与处置预案，推动客户侧闭环'],
        'req': ['熟悉常见攻击链与 Windows/Linux 日志分析', '了解 SIEM/态势感知类平台的使用与调优',
                '有 CISSP/CISP 证书者优先，优秀应届生亦可'],
    },
    {
        'id': 3, 'title': 'Java 开发工程师（安全产品）', 'city': '合肥', 'salary': '10K-18K',
        'dept': '产品研发部', 'type': '全职',
        'duty': ['参与态势感知/数据安全产品的后端开发', '负责核心模块设计、编码与性能优化',
                 '与安全研究团队配合实现检测引擎需求'],
        'req': ['3 年以上 Java 开发经验', '熟悉 Spring Boot、MySQL、Redis、Kafka', '有安全行业产品研发背景者优先'],
    },
    {
        'id': 4, 'title': '售前技术顾问', 'city': '杭州', 'salary': '9K-16K',
        'dept': '销售部', 'type': '全职',
        'duty': ['负责安全项目的技术交流、需求挖掘与方案编写', '配合销售完成投标技术文件与讲标',
                 '跟踪等保 2.0 / 关基保护等合规政策动向'],
        'req': ['熟悉主流安全产品体系与行业解决方案', '具备优秀的文档编写与表达能力', '有安全厂商售前经验者优先'],
    },
    {
        'id': 5, 'title': '安全研究员（实习）', 'city': '合肥', 'salary': '200元/天',
        'dept': '安全研究部', 'type': '实习',
        'duty': ['参与漏洞挖掘、复现与 PoC 编写', '维护内部漏洞知识库与工具链'],
        'req': ['对漏洞研究有浓厚兴趣，有 CTF 经历者优先', '每周可实习 4 天以上，实习期 6 个月'],
    },
]

HOME_CSS = """
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei",Arial,sans-serif;color:#333;background:#f6f8fb}
.hd{background:#0a3050;color:#fff;padding:14px 26px;display:flex;justify-content:space-between;align-items:center}
.hd b{font-size:18px}.hd span{font-size:12px;color:#7fa8c9}
.hd nav a{color:#cfe0ee;text-decoration:none;margin-left:20px;font-size:14px}
.hd nav a:hover,.hd nav a.on{color:#fff;border-bottom:2px solid #3f9bd8}
.banner{background:linear-gradient(115deg,#0a3050,#14568a);color:#fff;padding:44px 26px;text-align:center}
.banner h2{font-size:25px;margin-bottom:8px}.banner p{color:#b9d2e6;font-size:14px}
.wrap{max-width:1000px;margin:24px auto;padding:0 20px}
.card{background:#fff;border-radius:8px;padding:20px 26px;margin-bottom:18px;box-shadow:0 1px 4px rgba(10,50,90,.1)}
.card h3{border-left:4px solid #14568a;padding-left:10px;margin-bottom:14px;font-size:16px}
.job{border:1px solid #e2eaf2;border-radius:8px;padding:14px 18px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center}
.job:hover{border-color:#3f9bd8;background:#f8fbfe}
.job b{color:#0a3050;font-size:15px}.job .meta{color:#8898a8;font-size:12px;margin-top:4px}
.sal{color:#d4772e;font-size:14px;font-weight:700}
.btn{display:inline-block;background:#14568a;color:#fff;padding:8px 20px;border-radius:4px;font-size:13px;text-decoration:none}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;text-align:center;margin-bottom:18px}
.stats div{background:#fff;border-radius:8px;padding:16px}.stats b{font-size:22px;color:#14568a}.stats p{font-size:12px;color:#889;margin-top:4px}
table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:9px 12px;border-bottom:1px solid #e6ecf4;text-align:left}th{background:#f0f5fb;color:#0a3050}
ul{margin-left:18px}li{line-height:2;font-size:14px;color:#555}
.ft{background:#0a3050;color:#6f93b3;text-align:center;padding:16px;font-size:12px;line-height:1.8}
p.body{font-size:14px;line-height:2;color:#555}
"""


def page(title, active, body):
    nav = [('home', '/', '招聘首页'), ('jobs', '/jobs', '在招职位'), ('about', '/about', '关于我们')]
    links = ''
    for k, u, t in nav:
        cls = ' class="on"' if k == active else ''
        links += f'<a href="{u}"{cls}>{t}</a>'
    return f"""<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8">
<title>{title} - 离岛科技招聘</title><style>{HOME_CSS}</style></head><body>
<div class="hd"><b>离岛科技 · 2026 校园与社会招聘</b><nav>{links}</nav></div>
{body}
<div class="ft">ResumeKit v1.2 · Jinja2 模板引擎 · 简历问题请联系 HR 系统负责人<br>© 2026 离岛科技有限公司 人力资源部</div>
</body></html>"""


@app.route('/')
def home():
    body = """
<div class="banner"><h2>加入离岛，与攻防同行</h2><p>2026 届校园招聘与社会招聘同步进行中 · 工作地点：合肥 / 杭州</p></div>
<div class="wrap">
  <div class="stats">
    <div><b>300+</b><p>团队成员</p></div>
    <div><b>1200+</b><p>服务客户</p></div>
    <div><b>5</b><p>在招岗位</p></div>
    <div><b>9.30</b><p>网申截止</p></div>
  </div>
  <div class="card">
    <h3>为什么选择离岛</h3>
    <p class="body">离岛科技是省内领先的信息化与网络安全综合服务商。在这里，你将参与真实的企业级攻防项目、服务关键信息基础设施客户，并在成熟的双通道（技术/管理）晋升体系中快速成长。我们提供有竞争力的薪酬、六险一金、年度体检与攻防演练专项奖金。</p>
  </div>
  <div class="card">
    <h3>招聘流程</h3>
    <p class="body">网申/内推 → 简历筛选 → 技术面（1-2 轮）→ HR 面 → Offer。技术岗请重点准备项目经历与实操演示；安全服务岗可附上 CTF 名次、CVE 编号或 HVV 攻击报告（脱敏）。</p>
  </div>
</div>"""
    return page('招聘首页', 'home', body)


@app.route('/jobs')
def jobs():
    rows = ''
    for j in JOBS:
        rows += (f'<div class="job"><div><b><a href="/jobs/{j["id"]}" style="color:#0a3050;text-decoration:none">{j["title"]}</a></b>'
                 f'<div class="meta">{j["dept"]} · {j["city"]} · {j["type"]}</div></div>'
                 f'<div style="text-align:right"><div class="sal">{j["salary"]}</div>'
                 f'<a class="btn" style="margin-top:6px" href="/jobs/{j["id"]}">查看详情</a></div></div>')
    body = f'<div class="wrap"><div class="card"><h3>在招职位（{len(JOBS)}）</h3>{rows}</div></div>'
    return page('在招职位', 'jobs', body)


@app.route('/jobs/<int:job_id>')
def job_detail(job_id):
    job = next((j for j in JOBS if j['id'] == job_id), None)
    if job is None:
        abort(404)
    duties = ''.join(f'<li>{d}</li>' for d in job['duty'])
    reqs = ''.join(f'<li>{r}</li>' for r in job['req'])
    body = f"""
<div class="wrap">
  <div class="card">
    <h3>{job['title']} <span style="float:right;color:#d4772e;font-size:15px">{job['salary']}</span></h3>
    <table style="margin-bottom:16px">
      <tr><th style="width:110px">所属部门</th><td>{job['dept']}</td><th style="width:90px">工作城市</th><td>{job['city']}</td></tr>
      <tr><th>职位类型</th><td>{job['type']}</td><th>招聘人数</th><td>若干</td></tr>
    </table>
    <p class="body" style="font-weight:700;color:#0a3050">岗位职责</p><ul>{duties}</ul>
    <p class="body" style="font-weight:700;color:#0a3050;margin-top:10px">任职要求</p><ul>{reqs}</ul>
    <p style="margin-top:18px;font-size:13px;color:#889">
      投递方式：使用右侧「简历生成器」在线生成标准简历封面，发送至 hr@lidao.example，
      邮件标题请注明「应聘-{job['title']}-姓名」。
    </p>
    <p style="margin-top:12px"><a class="btn" href="/resume?name=你的姓名">立即生成简历封面 &raquo;</a></p>
  </div>
</div>"""
    return page(job['title'], 'jobs', body)


@app.route('/about')
def about():
    body = """
<div class="wrap">
  <div class="card"><h3>关于离岛科技</h3>
    <p class="body">离岛科技有限公司成立于 2014 年，总部位于合肥高新区，在北京、杭州设有分支机构。公司深耕网络安全与信息化建设领域，业务涵盖安全产品研发、安全服务、安全运营与信创集成，服务政府、金融、能源、制造等行业客户 1200 余家。</p>
  </div>
  <div class="card"><h3>联系我们</h3>
    <p class="body">简历投递：hr@lidao.example ｜ 咨询电话：0551-6530 9XXX（工作日 9:00-18:00）<br>公司地址：高新区创新大道 288 号离岛科技园 A 座</p>
  </div>
</div>"""
    return page('关于我们', 'about', body)


@app.route('/resume')
def resume():
    name = request.args.get('name', '求职者')
    # ResumeKit v1.1 升级 v1.2 时的兼容逻辑：占位符先替换、再交给模板引擎渲染
    source = TEMPLATE.replace('__NAME__', name)
    return render_template_string(source)


@app.route('/robots.txt')
def robots():
    from flask import Response
    return Response("User-agent: *\nDisallow: /static/app.py.bak\nDisallow: /resume\n",
                    mimetype='text/plain')


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=80)
