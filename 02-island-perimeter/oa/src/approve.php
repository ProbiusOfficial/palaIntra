<?php
require_once __DIR__ . '/common.php';
oa_header('我的审批', 'approve');
$items = [
    ['采购申请 · 渗透测试靶场授权续期', '安全部 陈工', '2026-08-29', '待我审批'],
    ['用章申请 · 项目合同（江淮重工二期）', '销售部 刘经理', '2026-08-27', '待我审批'],
    ['出差报销 · 态势感知二期驻场', '信息部 李工', '2026-08-22', '已通过'],
    ['权限申请 · 共享盘 dept 目录读写', '信息部 王工', '2026-08-18', '已通过'],
];
?>
<div class="card">
  <h3>审批待办与记录</h3>
  <table><tr><th>事项</th><th>发起人</th><th style="width:100px">日期</th><th style="width:90px">状态</th></tr>
  <?php foreach ($items as $i): $cls = ($i[3] === '待我审批') ? 'tag warn' : 'tag'; ?>
  <tr><td><?= htmlspecialchars($i[0]) ?></td><td><?= htmlspecialchars($i[1]) ?></td><td><?= $i[2] ?></td>
  <td><span class="<?= $cls ?>"><?= $i[3] ?></span></td></tr>
  <?php endforeach; ?>
  </table>
</div>
<?php oa_footer(); ?>
