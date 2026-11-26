<?php
require __DIR__ . '/common.php';
$items = [
    ['信创云平台 HC-Cloud', 'v3.2', '私有云 IaaS 底座，支持鲲鹏/飞腾/海光及麒麟/统信全栈适配，一云多芯统一管理。', '政府 / 金融 / 大型企业'],
    ['工业互联网安全网关 HC-Guard', 'v2.8', '工控协议深度解析（Modbus/S7/OPC-UA），边界隔离与白名单防护一体。', '制造 / 能源 / 轨交'],
    ['数据安全治理平台 HC-DSP', 'v1.9', '数据资产测绘、分类分级、动态脱敏与水印溯源，满足关基合规。', '金融 / 医疗 / 运营商'],
    ['态势感知平台 HC-SOC', 'v4.1', '全网资产测绘、威胁 hunting、soar 联动处置，7×24 安全运营标配。', '监管单位 / 集团客户'],
];
$stats = [['1200+','服务客户'],['300+','团队成员'],['40+','资质证书'],['16年','行业深耕']];
?>
<?php hx_header('产品服务', 'products'); ?>
<div class="banner" style="padding:38px 20px"><h2 style="font-size:22px">产品与服务</h2><p>自主品牌 + 全周期安全服务</p></div>
<div class="wrap">
  <div class="card"><div class="grid" style="grid-template-columns:repeat(4,1fr);text-align:center">
    <?php foreach ($stats as $s): ?><div><b style="font-size:22px;color:#2c5f9e"><?= $s[0] ?></b><p><?= $s[1] ?></p></div><?php endforeach; ?>
  </div></div>
  <?php foreach ($items as $i): ?>
  <div class="card">
    <h3><?= htmlspecialchars($i[0]) ?> <span style="color:#999;font-size:12px;font-weight:400"><?= $i[1] ?></span></h3>
    <p style="font-size:14px;line-height:1.9;color:#555"><?= htmlspecialchars($i[2]) ?></p>
    <p style="margin-top:8px;font-size:12px;color:#888">适用行业：<?= htmlspecialchars($i[3]) ?></p>
  </div>
  <?php endforeach; ?>
</div>
<?php hx_footer(); ?>
