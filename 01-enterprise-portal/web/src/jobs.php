<?php
require __DIR__ . '/common.php';
$jobs = [
    ['安全服务工程师（渗透方向）', '合肥 / 杭州', '8-15K', ['负责授权范围内的渗透测试与红队评估项目', '输出渗透测试报告并协助客户整改复测', '跟踪最新漏洞与攻防技术，参与内部工具开发'],
     ['熟悉 Web/内网渗透常见思路与工具链', '具备 Burp/Nmap/CS 等工具实操经验', '有 CTF 或 HVV 攻防演练经验者优先']],
    ['安全运营工程师（SOC）', '合肥', '7-12K', ['负责安全运营中心告警监测与分析研判', '参与应急响应与溯源取证', '编写运营月报与处置预案'],
     ['熟悉常见攻击链与日志分析', '了解 SIEM/态势感知平台使用', '有 CISSP/CISP 证书者优先']],
    ['Java 开发工程师', '合肥', '10-18K', ['参与安全产品后端开发与性能优化', '负责模块设计、编码与单元测试'],
     ['3 年以上 Java 开发经验', '熟悉 Spring Boot/MySQL/Redis', '有安全行业背景者优先']],
    ['售前技术顾问', '杭州', '9-16K', ['负责安全项目技术交流与方案编写', '配合销售完成投标技术部分'],
     ['熟悉等保 2.0 与关基保护条例', '具备良好文档与表达能力']],
];
?>
<?php hx_header('人才招聘', 'jobs'); ?>
<div class="banner" style="padding:38px 20px"><h2 style="font-size:22px">人才招聘</h2><p>与 300+ 安全同行者一起成长 · 简历投递：hr@huaxintech.example</p></div>
<div class="wrap">
  <?php foreach ($jobs as $j): ?>
  <div class="card">
    <h3><?= htmlspecialchars($j[0]) ?> <span style="float:right;font-weight:400;font-size:13px;color:#2c5f9e"><?= htmlspecialchars($j[1]) ?> ｜ <?= htmlspecialchars($j[2]) ?></span></h3>
    <p style="font-size:13px;color:#555;line-height:1.9"><b>岗位职责</b></p>
    <ul style="font-size:13px;color:#666;line-height:1.9;margin:4px 0 10px 18px">
      <?php foreach ($j[3] as $d): ?><li><?= htmlspecialchars($d) ?></li><?php endforeach; ?>
    </ul>
    <p style="font-size:13px;color:#555;line-height:1.9"><b>任职要求</b></p>
    <ul style="font-size:13px;color:#666;line-height:1.9;margin:4px 0 0 18px">
      <?php foreach ($j[4] as $r): ?><li><?= htmlspecialchars($r) ?></li><?php endforeach; ?>
    </ul>
  </div>
  <?php endforeach; ?>
</div>
<?php hx_footer(); ?>
