<?php
require_once __DIR__ . '/common.php';
oa_header('公告栏', 'announce');
$anns = oa_announcements();
?>
<div class="card">
  <h3>全部公告（<?= count($anns) ?>）</h3>
  <?php foreach ($anns as $i => $a): ?>
  <div class="ann">
    <a href="announce.php?id=<?= $i ?>"><?= $a['pinned'] ? '<span class="pin">置顶</span>' : '' ?><?= htmlspecialchars($a['title']) ?></a>
    <div class="meta"><?= htmlspecialchars($a['author']) ?> · <?= $a['date'] ?></div>
  </div>
  <?php endforeach; ?>
</div>
<?php oa_footer(); ?>
