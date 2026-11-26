<?php
namespace app\index\controller;
use think\Controller;

/**
 * 内网业务系统布局基类（v1.2）
 */
abstract class Base extends Controller
{
    protected function page($title, $active, $content)
    {
        $nav = [
            'home'    => ['/index.php', '系统首页'],
            'order'   => ['/index.php?s=/index/order', '订单系统'],
            'report'  => ['/index.php?s=/index/report', '报表中心'],
            'about'   => ['/index.php?s=/index/about', '系统关于'],
        ];
        $menu = '';
        foreach ($nav as $k => [$u, $t]) {
            $on = ($k === $active) ? ' class="on"' : '';
            $menu .= "<a href=\"{$u}\"{$on}>{$t}</a>";
        }
        $css = <<<'CSS'
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei",Arial,sans-serif;color:#333;background:#f2f5f0}
.hd{background:#14532d;color:#fff;padding:12px 26px;display:flex;justify-content:space-between;align-items:center}
.hd b{font-size:17px}.hd span{font-size:12px;color:#a7d0b4}
.menu{background:#1d6b3c;padding:0 26px}
.menu a{display:inline-block;color:#d3e8da;padding:11px 18px;font-size:14px;text-decoration:none}
.menu a.on{background:#fff;color:#14532d;border-radius:6px 6px 0 0}
.wrap{max-width:1040px;margin:22px auto;padding:0 20px}
.card{background:#fff;border-radius:8px;padding:20px 26px;margin-bottom:18px;box-shadow:0 1px 4px rgba(10,60,30,.1)}
.card h3{border-left:4px solid #1d6b3c;padding-left:10px;margin-bottom:14px;font-size:16px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;text-align:center}
.stats div{background:#eff7f1;border-radius:6px;padding:16px}
.stats b{font-size:22px;color:#1d6b3c}.stats p{font-size:12px;color:#889;margin-top:4px}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:9px 12px;border-bottom:1px solid #e5efe8;text-align:left}
th{background:#f1f7f3;color:#14532d}
.tag{display:inline-block;padding:2px 10px;border-radius:10px;font-size:12px;background:#e3f2e7;color:#1d6b3c}
.tag.warn{background:#fdf0e3;color:#b26a00}
a{color:#1d6b3c}
.ft{background:#14532d;color:#7ca98b;text-align:center;padding:14px;font-size:12px;line-height:1.8}
.bar{display:inline-block;background:#2e8b57;height:18px;border-radius:3px}
CSS;
        return "<!DOCTYPE html><html lang=\"zh-CN\"><head><meta charset=\"utf-8\"><title>{$title} - 离岛科技内网业务系统</title><style>{$css}</style></head><body>"
            . '<div class="hd"><b>离岛科技 · 内网业务系统</b><span>生产环境 ｜ 内部访问 ｜ 2026</span></div>'
            . "<div class=\"menu\">{$menu}</div><div class=\"wrap\">{$content}</div>"
            . '<div class="ft">LidaoBiz System v2.3 · Powered by <b>ThinkPHP v5.0.23</b> (build 20180411)<br>© 2026 离岛科技有限公司 信息部</div>'
            . '</body></html>';
    }

    protected function orders()
    {
        return [
            ['SO-20260825-001', '合肥城投', '信创云平台扩容(32节点)', 1860000.00, '已回款', '2026-08-25'],
            ['SO-20260821-014', '皖江银行', '态势感知二期建设', 925000.00, '实施中', '2026-08-21'],
            ['SO-20260815-007', '江淮重工', '工控安全网关采购(60台)', 648000.00, '已回款', '2026-08-15'],
            ['SO-20260809-021', '省医保局', '数据安全治理平台试点', 437000.00, '实施中', '2026-08-09'],
            ['SO-20260802-011', ' Metro 合肥地铁', '渗透测试年度服务', 260000.00, '已完成', '2026-08-02'],
            ['SO-20260728-003', '黄山文旅', '门户网站改版+等保整改', 158000.00, '已回款', '2026-07-28'],
        ];
    }
}
