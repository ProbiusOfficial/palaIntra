<?php
require_once __DIR__ . '/common.php';
oa_header('工作台', 'portal');
$anns = oa_announcements();
?>
<div class="card">
  <h3>概览</h3>
  <div class="grid">
    <div><b>4</b><p>未读公告</p></div>
    <div><b>2</b><p>待办审批</p></div>
    <div><b>1</b><p>未处理工单</p></div>
    <div><b>08-31</b><p>今日考勤正常</p></div>
  </div>
</div>
<div class="card">
  <h3>最新公告 <a style="float:right;font-size:12px;color:#888" href="announce.php">全部 &raquo;</a></h3>
  <?php foreach ($anns as $i => $a): if (!$a['pinned'] && $i > 2) continue; ?>
  <div class="ann">
    <a href="announce.php?id=<?= $i ?>"><?= $a['pinned'] ? '<span class="pin">置顶</span>' : '' ?><?= htmlspecialchars($a['title']) ?></a>
    <div class="meta"><?= htmlspecialchars($a['author']) ?> · <?= $a['date'] ?></div>
  </div>
  <?php endforeach; ?>
</div>
<div class="card">
  <h3>快捷入口</h3>
  <p style="font-size:14px;line-height:2.2;color:#555">
    · 内网业务系统（LidaoBiz）：<a href="http://172.28.0.10/" style="color:#0f4c75">http://172.28.0.10/</a>（仅内网）<br>
    · IT 工单：OA 工单 → 信息部 ｜ 台账系统见共享盘 \\fs01\dept<br>
    · 口令策略：内外网系统严禁共用口令（安全部 9 月专项审计）
  </p>
</div>
<?php oa_footer(); ?>
