<?php
require __DIR__ . '/common.php';
$page  = max(1, (int)($_GET['page'] ?? 1));
$per   = 5;
$total = $db->query('SELECT COUNT(*) c FROM news')->fetch_assoc()['c'];
$pages = max(1, ceil($total / $per));
$stmt  = $db->prepare('SELECT id, title, pubdate, LEFT(content,80) preview FROM news ORDER BY id DESC LIMIT ? OFFSET ?');
$off   = ($page - 1) * $per;
$stmt->bind_param('ii', $per, $off);
$stmt->execute();
$rows = $stmt->get_result();
?>
<?php hx_header('新闻中心', 'news'); ?>
<div class="wrap">
  <div class="card">
    <h3>新闻中心</h3>
    <table>
      <tr><th style="width:90px">日期</th><th>标题</th><th style="width:45%">摘要</th></tr>
      <?php while ($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['pubdate']) ?></td>
        <td><a href="news.php?id=<?= (int)$r['id'] ?>" style="color:#2c5f9e;text-decoration:none"><?= htmlspecialchars($r['title']) ?></a></td>
        <td style="color:#888;font-size:13px"><?= htmlspecialchars(mb_substr((string)$r['preview'], 0, 46)) ?>…</td>
      </tr>
      <?php endwhile; ?>
    </table>
    <p style="margin-top:14px;font-size:13px">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i == $page): ?><b style="color:#2c5f9e">[<?= $i ?>]</b>
        <?php else: ?><a href="list.php?page=<?= $i ?>" style="color:#666;text-decoration:none">[<?= $i ?>]</a><?php endif; ?>
      <?php endfor; ?>
    </p>
  </div>
</div>
<?php hx_footer(); ?>
