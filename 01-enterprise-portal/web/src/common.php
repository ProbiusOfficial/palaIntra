<?php
/* HXCMS v1.2 公共布局与工具函数 */
require_once __DIR__ . '/db.php';

function hx_header(string $title, string $active = ''): void {
    $nav = [
        'home'     => ['index.php', '首页'],
        'news'     => ['list.php', '新闻中心'],
        'products' => ['products.php', '产品服务'],
        'jobs'     => ['jobs.php', '人才招聘'],
        'contact'  => ['contact.php', '联系我们'],
    ];
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . htmlspecialchars($title) . ' - 华信科技</title><style>'
        . '*{margin:0;padding:0;box-sizing:border-box}'
        . 'body{font-family:"Microsoft YaHei",Arial,sans-serif;color:#333;background:#f5f7fa}'
        . '.top{background:#1f3a5f;color:#fff}'
        . '.top-in{max-width:1000px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;padding:14px 20px}'
        . '.logo{font-size:20px;font-weight:700;letter-spacing:1px}.logo span{color:#7fb3ff;font-size:12px;font-weight:400;margin-left:8px}'
        . '.nav a{color:#cdd9ea;text-decoration:none;margin-left:22px;font-size:14px;padding:6px 2px}'
        . '.nav a.on,.nav a:hover{color:#fff;border-bottom:2px solid #4a90d9}'
        . '.banner{background:linear-gradient(120deg,#1f3a5f,#2c5f9e);color:#fff;padding:52px 20px;text-align:center}'
        . '.banner h2{font-size:26px;margin-bottom:10px}.banner p{color:#c9d8ec;font-size:14px}'
        . '.wrap{max-width:1000px;margin:26px auto;padding:0 20px}'
        . '.card{background:#fff;border-radius:8px;padding:22px 26px;margin-bottom:20px;box-shadow:0 1px 4px rgba(20,40,80,.08)}'
        . '.card h3{border-left:4px solid #2c5f9e;padding-left:10px;margin-bottom:14px;font-size:17px}'
        . '.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}'
        . '.grid div{background:#f2f6fb;border-radius:6px;padding:14px}'
        . '.grid b{color:#1f3a5f}.grid p{font-size:12px;color:#777;margin-top:6px;line-height:1.6}'
        . 'ul.news{list-style:none}ul.news li{padding:9px 0;border-bottom:1px dashed #e3e9f2;font-size:14px}'
        . 'ul.news a{color:#2c5f9e;text-decoration:none}ul.news a:hover{text-decoration:underline}'
        . 'ul.news .date{float:right;color:#9aa7b8;font-size:12px}'
        . '.foot{background:#22314a;color:#8fa1bd;text-align:center;padding:18px;font-size:12px;margin-top:30px;line-height:1.8}'
        . 'table{width:100%;border-collapse:collapse;font-size:14px}th,td{padding:9px 12px;border-bottom:1px solid #e6ecf4;text-align:left}'
        . 'th{background:#f0f5fb;color:#1f3a5f}'
        . 'input,textarea,select{padding:8px;border:1px solid #cdd7e4;border-radius:4px;font-size:14px}'
        . 'button,.btn{background:#2c5f9e;color:#fff;border:0;padding:9px 22px;border-radius:4px;font-size:14px;cursor:pointer;text-decoration:none;display:inline-block}'
        . '.btn.gray{background:#8a97a8}'
        . '</style></head><body>'
        . '<div class="top"><div class="top-in"><div class="logo">华信科技<span>HUAXIN TECH</span></div><div class="nav">';
    foreach ($nav as $k => [$u, $t]) {
        echo '<a href="' . $u . '"' . ($k === $active ? ' class="on"' : '') . '>' . $t . '</a>';
    }
    echo '<a href="login.php">员工登录</a></div></div></div>';
}

function hx_footer(): void {
    echo '<div class="foot">华信科技有限公司 · 2009-2026<br>'
        . '地址：高新区科创大道 88 号华信大厦 ｜ 电话：0551-6588XXXX ｜ Powered by <b>HXCMS v1.2</b></div>'
        . '</body></html>';
}

function hx_date_cn(string $d): string {
    return $d;
}
