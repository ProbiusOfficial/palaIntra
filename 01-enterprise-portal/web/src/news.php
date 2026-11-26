<?php
require __DIR__ . '/common.php';
/* 新闻详情页：早期代码，参数未做参数化处理（历史遗留） */
$id  = $_GET['id'] ?? '1';
$sql = "SELECT id, title, content, pubdate FROM news WHERE id = " . $id;
$res = $db->query($sql);
if ($res === false) {
    die('查询错误: ' . htmlspecialchars($db->error));
}
$row = $res->fetch_assoc();
if (!$row) {
    die('新闻不存在');
}
$rel = $db->query('SELECT id, title FROM news WHERE id <> ' . (int)$row['id'] . ' ORDER BY id DESC LIMIT 5');
?>
<?php hx_header(htmlspecialchars($row['title']), 'news'); ?>
<div class="wrap">
  <div class="card">
    <h3 style="border:0;padding:0"><?= htmlspecialchars($row['title']) ?></h3>
    <p style="color:#9aa7b8;font-size:12px;margin:8px 0 16px">发布时间：<?= htmlspecialchars($row['pubdate']) ?> ｜ 来源：信息部</p>
    <div style="font-size:14px;line-height:2.1;color:#444"><?= nl2br(htmlspecialchars($row['content'])) ?></div>
    <p style="margin-top:22px"><a class="btn gray" href="list.php">&laquo; 返回列表</a></p>
  </div>
  <div class="card">
    <h3>相关新闻</h3>
    <ul class="news">
      <?php while ($r = $rel->fetch_assoc()): ?>
      <li><a href="news.php?id=<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['title']) ?></a></li>
      <?php endwhile; ?>
    </ul>
  </div>
</div>
<?php hx_footer(); ?>
