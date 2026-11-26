<?php
require __DIR__ . '/common.php';
$offices = [
    ['合肥总部', '高新区科创大道 88 号华信大厦 18F', '0551-6588 80XX', 'hf@huaxintech.example'],
    ['杭州分公司', '滨江区江陵路 88 号研发产业园 3 号楼 6F', '0571-8602 1XXX', 'hz@huaxintech.example'],
    ['7×24 应急热线', '安全事件响应与支持', '400-8068-110', 'soc@huaxintech.example'],
];
?>
<?php hx_header('联系我们', 'contact'); ?>
<div class="banner" style="padding:38px 20px"><h2 style="font-size:22px">联系我们</h2><p>商务合作与应急支持</p></div>
<div class="wrap">
  <div class="card"><h3>办公地点</h3>
    <table><tr><th>机构</th><th>地址</th><th>电话</th><th>邮箱</th></tr>
    <?php foreach ($offices as $o): ?>
    <tr><td><b><?= htmlspecialchars($o[0]) ?></b></td><td><?= htmlspecialchars($o[1]) ?></td><td><?= htmlspecialchars($o[2]) ?></td><td><?= htmlspecialchars($o[3]) ?></td></tr>
    <?php endforeach; ?></table>
  </div>
  <div class="card"><h3>商务咨询</h3>
    <p style="font-size:14px;color:#666;line-height:2">请致电各办公点或发送邮件，我们将在 1 个工作日内回复。<br>涉密项目请通过客户经理线下对接。</p>
  </div>
</div>
<?php hx_footer(); ?>
