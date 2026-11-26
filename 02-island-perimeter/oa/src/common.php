<?php
/* 离岛 OA - 共享数据与布局 */
session_start();

function oa_check(): void {
    if (empty($_SESSION['oa'])) {
        header('Location: index.php');
        exit;
    }
}

function oa_announcements(): array {
    $flag2 = getenv('FLAG2') ?: 'flag-t2-flag2-not-set';
    return [
        1 => ['title' => '【2026-08-28】关于 9 月攻防演练的内部通报',
              'author' => '信息部 · 安全员', 'date' => '2026-08-28', 'pinned' => true,
              'body' => "本次演练外部队伍已成功突破边界系统。请各部门自查口令强度，严禁内外网系统共用口令。\n\n"
                      . "经领导小组批准，现公布本次演练内网核查凭证（用于核查打点，请勿外传）：\n\n"
                      . "    【内网核查凭证】{$flag2}\n\n"
                      . "各单位接此通报后，请于 9 月 5 日前完成自查并回执。"],
        2 => ['title' => '【2026-08-20】容器运维平台整改进度公示',
              'author' => '信息部 · 运维组', 'date' => '2026-08-20', 'pinned' => true,
              'body' => "docker 运维接口（172.29.0.30:2375）未启用认证问题已列入整改清单，整改前仅限内网运维网段访问。\n\n"
                      . "宿主机上存放有演练打点文件 /flag（仅 root 可读），请各组注意保密。\n\n"
                      . "整改责任人：运维组 王工。"],
        3 => ['title' => '【2026-08-25】关于新版 Biz 系统上线后旧报表停用的通知',
              'author' => '信息部 · 应用组', 'date' => '2026-08-25', 'pinned' => false,
              'body' => '内网业务系统(LidaoBiz) v2.3 已上线，报表中心数据完整，旧版报表导出通道于 9 月 10 日停用，请及时迁移。'],
        4 => ['title' => '【2026-08-12】中秋节值班安排（草案）',
              'author' => '行政部', 'date' => '2026-08-12', 'pinned' => false,
              'body' => '9 月 24-26 日放假调休，运维值班表将于 9 月 15 日前在 OA 公布，请各组提前报送值班人选。'],
    ];
}

function oa_contacts(): array {
    return [
        ['王工', '信息部 · 运维组', '内线 8801', 'wang.g@lidao.example'],
        ['李工', '信息部 · 应用组', '内线 8802', 'li.s@lidao.example'],
        ['张主任', '信息部 · 主任', '内线 8800', 'zhang.z@lidao.example'],
        ['陈工', '安全部 · 蓝队', '内线 8810', 'chen.l@lidao.example'],
        ['刘经理', '销售部 · 大客户', '内线 8606', 'liu.j@lidao.example'],
    ];
}

function oa_header(string $title, string $active = ''): void {
    oa_check();
    $u = htmlspecialchars($_SESSION['oa']);
    $nav = ['portal' => ['portal.php', '工作台'], 'announce' => ['announce.php', '公告栏'],
            'contacts' => ['contacts.php', '通讯录'], 'approve' => ['approve.php', '我的审批']];
    $menu = '';
    foreach ($nav as $k => [$link, $t]) {
        $on = ($k === $active) ? ' class="on"' : '';
        $menu .= "<a href=\"{$link}\"{$on}>{$t}</a>";
    }
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><title>' . htmlspecialchars($title)
        . ' - 离岛 OA</title><style>'
        . '*{margin:0;padding:0;box-sizing:border-box}body{font-family:"Microsoft YaHei";background:#f0f4f8;color:#333}'
        . '.hd{background:#0f4c75;color:#fff;padding:12px 26px;display:flex;justify-content:space-between;align-items:center}'
        . '.hd b{font-size:17px}.hd span{font-size:13px;color:#bcd8ea}.hd a{color:#ffd479;font-size:13px;text-decoration:none;margin-left:12px}'
        . '.menu{background:#14709e;padding:0 26px}.menu a{display:inline-block;color:#d3e8f2;padding:11px 18px;font-size:14px;text-decoration:none}'
        . '.menu a.on{background:#fff;color:#0f4c75;border-radius:6px 6px 0 0}'
        . '.wrap{max-width:1000px;margin:22px auto;padding:0 20px}'
        . '.card{background:#fff;border-radius:8px;padding:20px 26px;margin-bottom:18px;box-shadow:0 1px 4px rgba(10,50,80,.1)}'
        . '.card h3{border-left:4px solid #14709e;padding-left:10px;margin-bottom:14px;font-size:16px}'
        . '.ann{border-left:4px solid #14709e;background:#f5fafd;border-radius:0 6px 6px 0;padding:12px 16px;margin-bottom:10px}'
        . '.ann a{color:#0f4c75;text-decoration:none;font-size:14px}.ann a:hover{text-decoration:underline}'
        . '.ann .meta{color:#8fa6b8;font-size:12px;margin-top:4px}'
        . '.pin{display:inline-block;background:#e74c3c;color:#fff;font-size:11px;border-radius:3px;padding:1px 7px;margin-right:6px}'
        . 'table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:9px 12px;border-bottom:1px solid #e3edf4;text-align:left}'
        . 'th{background:#f0f7fb;color:#0f4c75}'
        . '.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;text-align:center}'
        . '.grid div{background:#eef6fb;border-radius:6px;padding:16px}.grid b{font-size:22px;color:#14709e}.grid p{font-size:12px;color:#889;margin-top:4px}'
        . '.tag{display:inline-block;padding:2px 10px;border-radius:10px;font-size:12px;background:#e3f2e7;color:#1d6b3c}'
        . '.tag.warn{background:#fdf0e3;color:#b26a00}'
        . '.btn{display:inline-block;background:#14709e;color:#fff;padding:8px 20px;border-radius:4px;font-size:13px;text-decoration:none;border:0;cursor:pointer}'
        . '.ft{background:#0f4c75;color:#7fa8c0;text-align:center;padding:13px;font-size:12px}'
        . '</style></head><body>'
        . '<div class="hd"><b>离岛 OA 协同办公平台</b><span>' . $u . ' ｜ 内网专用<a href="logout.php">退出登录</a></span></div>'
        . "<div class=\"menu\">{$menu}</div><div class=\"wrap\">";
}

function oa_footer(): void {
    echo '</div><div class="ft">Lidao OA v3.1（2019）· 仅限内网访问 · © 2026 离岛科技有限公司</div></body></html>';
}
