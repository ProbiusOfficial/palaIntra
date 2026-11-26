<?php
/* 管理后台布局（含鉴权） */
function admin_guard(): void {
    session_start();
    if (empty($_SESSION['admin'])) {
        header('Location: ../login.php');
        exit;
    }
}
function admin_header(string $title, string $active = ''): void {
    $nav = ['dashboard' => ['dashboard.php', '仪表盘'], 'news' => ['news_manage.php', '新闻管理'],
            'upload' => ['upload.php', '附件上传'], 'notes' => ['notes.php', '运维备忘']];
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><title>' . htmlspecialchars($title)
        . ' - 后台管理</title><style>'
        . '*{margin:0;padding:0;box-sizing:border-box}body{font-family:"Microsoft YaHei";background:#eef2f7;color:#333}'
        . '.hd{background:#1f3a5f;color:#fff;padding:12px 24px;display:flex;justify-content:space-between;align-items:center}'
        . '.hd b{font-size:16px}.hd span{font-size:12px;color:#9db4d4}.hd a{color:#ffd479;font-size:13px;text-decoration:none;margin-left:14px}'
        . '.menu{background:#2c4a73;padding:0 24px}.menu a{display:inline-block;color:#c9d8ec;padding:11px 18px;font-size:14px;text-decoration:none}'
        . '.menu a.on{background:#fff;color:#1f3a5f;border-radius:6px 6px 0 0}'
        . '.wrap{max-width:1020px;margin:24px auto;padding:0 20px}'
        . '.card{background:#fff;border-radius:8px;padding:22px 26px;margin-bottom:18px;box-shadow:0 1px 4px rgba(20,40,80,.08)}'
        . '.card h3{border-left:4px solid #2c5f9e;padding-left:10px;margin-bottom:14px;font-size:16px}'
        . '.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;text-align:center}'
        . '.stats div{background:#f2f6fb;border-radius:6px;padding:16px}.stats b{font-size:24px;color:#2c5f9e}.stats p{font-size:12px;color:#889;margin-top:4px}'
        . 'table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:9px 12px;border-bottom:1px solid #e6ecf4;text-align:left}'
        . 'th{background:#f0f5fb;color:#1f3a5f}'
        . 'input,textarea{padding:8px;border:1px solid #cdd7e4;border-radius:4px;font-size:14px;width:100%}'
        . 'button,.btn{background:#2c5f9e;color:#fff;border:0;padding:9px 20px;border-radius:4px;font-size:13px;cursor:pointer;text-decoration:none;display:inline-block}'
        . '.btn.gray{background:#8a97a8}.btn.red{background:#c0574f}'
        . '.ok{color:#1e7e46;font-size:14px;margin-bottom:10px}'
        . '</style></head><body>'
        . '<div class="hd"><b>华信门户 · 管理后台</b><span>欢迎, ' . htmlspecialchars($_SESSION['admin'])
        . '<a href="../index.php">查看站点</a><a href="logout.php">退出</a></span></div><div class="menu">';
    foreach ($nav as $k => [$u, $t]) {
        echo '<a href="' . $u . '"' . ($k === $active ? ' class="on"' : '') . '>' . $t . '</a>';
    }
    echo '</div><div class="wrap">';
}
function admin_footer(): void {
    echo '</div><div style="text-align:center;color:#9aa7b8;font-size:11px;padding:14px">HXCMS v1.2 Admin © 2026</div></body></html>';
}
