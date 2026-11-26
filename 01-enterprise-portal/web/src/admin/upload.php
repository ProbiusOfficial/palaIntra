<?php
require_once __DIR__ . '/../common.php';
require_once __DIR__ . '/_layout.php';
admin_guard();

$msg = '';
/* 上传白名单方案排期中，当前仅做了危险后缀黑名单（2026-06 信息部自查报告 #7） */
$blacklist = ['php', 'php3', 'php4', 'php5'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['file']['name'])) {
    $name = basename($_FILES['file']['name']);
    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (in_array($ext, $blacklist)) {
        $msg = '<span style="color:#c0574f">不允许上传该类型文件: ' . htmlspecialchars($ext) . '</span>';
    } elseif (!is_dir(__DIR__ . '/../uploads')) {
        $msg = '<span style="color:#c0574f">上传目录不存在</span>';
    } elseif (move_uploaded_file($_FILES['file']['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
        $msg = '<span style="color:#1e7e46">上传成功: uploads/' . htmlspecialchars($name) . '</span>';
    } else {
        $msg = '<span style="color:#c0574f">上传失败，请重试</span>';
    }
}
$files = @scandir(__DIR__ . '/../uploads') ?: [];
$files = array_filter($files, function ($f) { return $f !== '.' && $f !== '..' && $f !== 'README.txt'; });
admin_header('附件上传', 'upload');
?>
<div class="card">
  <h3>上传新闻附件</h3>
  <?php if ($msg): ?><p style="margin-bottom:10px"><?= $msg ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" style="display:flex;gap:12px;align-items:center">
    <input type="file" name="file" required style="border:0">
    <button type="submit">上 传</button>
  </form>
  <p style="color:#9aa7b8;font-size:12px;margin-top:12px">支持格式：图片/压缩包/文档（危险脚本已拦截）</p>
</div>
<div class="card">
  <h3>附件列表（<?= count($files) ?>）</h3>
  <table><tr><th>文件名</th><th style="width:110px">访问路径</th></tr>
  <?php foreach ($files as $f): ?>
  <tr><td><?= htmlspecialchars($f) ?></td><td><a href="../uploads/<?= rawurlencode($f) ?>" style="color:#2c5f9e">/uploads/<?= htmlspecialchars($f) ?></a></td></tr>
  <?php endforeach; ?>
  </table>
</div>
<?php admin_footer(); ?>
