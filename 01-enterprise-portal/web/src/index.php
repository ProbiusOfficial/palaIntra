<?php
require __DIR__ . '/common.php';
$res = $db->query('SELECT id, title, pubdate FROM news ORDER BY id DESC LIMIT 4');
$products = [
    ['信创云平台', '面向政企客户的私有云底座，支持国产化芯片与操作系统全栈适配。'],
    ['工业互联网安全网关', '面向工控现场的边界防护与协议深度解析，已服务 200+ 制造企业。'],
    ['数据安全治理平台', '数据分类分级、脱敏与审计一体化，满足关基行业合规要求。'],
    ['态势感知大屏', '全网威胁统一呈现与联动处置，7×24 安全运营中心标配。'],
    ['应急响应服务', '安全事件分钟级响应，提供取证溯源与加固整改闭环。'],
    ['渗透测试服务', '授权范围内模拟真实攻击，输出可落地的整改建议报告。'],
];
?>
<?php hx_header('首页', 'home'); ?>
<div class="banner">
  <h2>数字化转型 · 安全护航</h2>
  <p>专注企业信息化建设与网络安全服务十六年，服务客户 1200+</p>
</div>
<div class="wrap">
  <div class="card">
    <h3>新闻动态 <a href="list.php" style="float:right;font-size:12px;color:#888">更多 &raquo;</a></h3>
    <ul class="news">
      <?php while ($row = $res->fetch_assoc()): ?>
      <li><a href="news.php?id=<?= (int)$row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a>
        <span class="date"><?= htmlspecialchars($row['pubdate']) ?></span></li>
      <?php endwhile; ?>
    </ul>
  </div>
  <div class="card">
    <h3>产品与服务</h3>
    <div class="grid">
      <?php foreach ($products as $p): ?>
      <div><b><?= htmlspecialchars($p[0]) ?></b><p><?= htmlspecialchars($p[1]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <h3>公司简介</h3>
    <p style="font-size:14px;line-height:2;color:#555">华信科技成立于 2009 年，总部位于合肥高新区，是省内领先的信息化建设与网络安全综合服务商。公司现有员工 300 余人，其中研发人员占比超过 60%，持有各类资质证书 40 余项，先后为政府、金融、能源、制造等行业客户提供信息化规划、系统开发、安全运营等全生命周期服务。</p>
  </div>
</div>
<?php hx_footer(); ?>
