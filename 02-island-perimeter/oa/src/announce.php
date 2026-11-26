<?php
require_once __DIR__ . '/common.php';
$anns = oa_announcements();
$id   = (int)($_GET['id'] ?? 0);
if (!isset($anns[$id])) {
    oa_header('公告栏', 'announce');
    echo '<div class="card"><h3>公告栏</h3><p style="color:#888">公告不存在</p></div>';
    oa_footer();
    exit;
}
$a = $anns[$id];
oa_header('公告详情', 'announce');
?>
<div class="card">
  <h3><?= $a['pinned'] ? '<span class="pin">置顶</span>' : '' ?><?= htmlspecialchars($a['title']) ?></h3>
  <p style="color:#8fa6b8;font-size:12px;margin:6px 0 16px"><?= htmlspecialchars($a['author']) ?> · <?= $a['date'] ?></p>
  <div style="font-size:14px;line-height:2;color:#444;white-space:pre-wrap"><?= htmlspecialchars($a['body']) ?></div>
  <p style="margin-top:18px"><a class="btn" href="announce.php">&laquo; 返回公告栏</a></p>
</div>
<?php oa_footer(); ?>
