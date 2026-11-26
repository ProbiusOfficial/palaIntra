<?php
require_once __DIR__ . '/../common.php';
require_once __DIR__ . '/_layout.php';
admin_guard();

$stat_news  = $db->query('SELECT COUNT(*) c FROM news')->fetch_assoc()['c'];
$stat_user  = $db->query('SELECT COUNT(*) c FROM users')->fetch_assoc()['c'];
$stat_asset = $db->query('SELECT COUNT(*) c FROM it_assets')->fetch_assoc()['c'];
$stat_file  = count((array)@scandir('../uploads')) - 2;
$latest = $db->query('SELECT id, title, pubdate FROM news ORDER BY id DESC LIMIT 5');
admin_header('仪表盘', 'dashboard');
?>
<div class="card">
  <h3>运营概览</h3>
  <div class="stats">
    <div><b><?= (int)$stat_news ?></b><p>新闻条目</p></div>
    <div><b><?= (int)$stat_user ?></b><p>系统账号</p></div>
    <div><b><?= (int)$stat_file ?></b><p>附件数量</p></div>
    <div><b><?= (int)$stat_asset ?></b><p>资产登记</p></div>
  </div>
</div>
<div class="card">
  <h3>最近发布的新闻</h3>
  <table><tr><th>日期</th><th>标题</th><th style="width:70px">操作</th></tr>
  <?php while ($r = $latest->fetch_assoc()): ?>
  <tr><td><?= htmlspecialchars($r['pubdate']) ?></td><td><?= htmlspecialchars($r['title']) ?></td>
  <td><a href="../news.php?id=<?= (int)$r['id'] ?>" style="color:#2c5f9e">预览</a></td></tr>
  <?php endwhile; ?>
  </table>
</div>
<div class="card">
  <h3>待办提醒</h3>
  <ul style="font-size:14px;line-height:2.2;color:#555;margin-left:18px">
    <li>【安全】10 月将执行季度口令轮换，相关事项见运维备忘</li>
    <li>【资产】内网资产台账季度盘点已完成</li>
    <li>【系统】CMS 版本 v1.2，厂商已停止维护，升级排期中</li>
  </ul>
</div>
<?php admin_footer(); ?>
