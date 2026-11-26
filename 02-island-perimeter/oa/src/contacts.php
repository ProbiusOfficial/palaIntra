<?php
require_once __DIR__ . '/common.php';
oa_header('通讯录', 'contacts');
?>
<div class="card">
  <h3>公司通讯录（内线）</h3>
  <table><tr><th style="width:100px">姓名</th><th>部门 / 岗位</th><th style="width:100px">内线</th><th>邮箱</th></tr>
  <?php foreach (oa_contacts() as $c): ?>
  <tr><td><b><?= htmlspecialchars($c[0]) ?></b></td><td><?= htmlspecialchars($c[1]) ?></td><td><?= htmlspecialchars($c[2]) ?></td><td><?= htmlspecialchars($c[3]) ?></td></tr>
  <?php endforeach; ?>
  </table>
</div>
<?php oa_footer(); ?>
