<?php
require_once __DIR__ . '/../common.php';
require_once __DIR__ . '/_layout.php';
admin_guard();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'add') {
        $t = trim($_POST['title'] ?? '');
        $c = trim($_POST['content'] ?? '');
        if ($t !== '' && $c !== '') {
            $stmt = $db->prepare('INSERT INTO news (title, content, pubdate) VALUES (?, ?, CURDATE())');
            $stmt->bind_param('ss', $t, $c);
            $stmt->execute();
            $msg = '发布成功';
        } else {
            $msg = '标题和内容不能为空';
        }
    } elseif ($act === 'del') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $db->prepare('DELETE FROM news WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $msg = '已删除 #' . $id;
    }
}
$rows = $db->query('SELECT id, title, pubdate FROM news ORDER BY id DESC');
admin_header('新闻管理', 'news');
?>
<?php if ($msg): ?><div class="card ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="card">
  <h3>发布新新闻</h3>
  <form method="post" style="max-width:720px">
    <input type="hidden" name="act" value="add">
    <p style="margin:6px 0 14px"><input name="title" placeholder="新闻标题" required></p>
    <p style="margin:6px 0 14px"><textarea name="content" rows="5" placeholder="正文内容" required></textarea></p>
    <button type="submit">发 布</button>
  </form>
</div>
<div class="card">
  <h3>已发布（<?= $rows->num_rows ?>）</h3>
  <table><tr><th style="width:90px">日期</th><th>标题</th><th style="width:80px">操作</th></tr>
  <?php while ($r = $rows->fetch_assoc()): ?>
  <tr><td><?= htmlspecialchars($r['pubdate']) ?></td><td><?= htmlspecialchars($r['title']) ?></td>
    <td><form method="post" style="display:inline" onsubmit="return confirm('确认删除该新闻？')">
      <input type="hidden" name="act" value="del"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <button class="btn red" style="padding:4px 12px">删除</button></form></td></tr>
  <?php endwhile; ?>
  </table>
</div>
<?php admin_footer(); ?>
