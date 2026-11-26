<?php
require_once __DIR__ . '/../common.php';
require_once __DIR__ . '/_layout.php';
admin_guard();
admin_header('运维备忘', 'notes');
?>
<div class="card">
  <h3>运维交接备忘（2026-08 更新）</h3>
  <pre style="background:#f6f8fa;padding:16px;border-radius:6px;line-height:2;font-size:13px;color:#444;white-space:pre-wrap">
【信息部内部资料，严禁外传】

1. 门户后台口令已按季度轮换，新口令走保险柜流程，不要写在这里。

2. 内网 db-cache 服务器（172.27.0.20）：
   - SSH 运维账号: ops / Ops@Lab2026   （10 月强制轮换，提前生成新口令）
   - Redis 6379 仍未配置认证，安全组已限制来源网段，暂缓整改
   - 服务器上存放核心业务缓存数据，flag 类敏感文件在 /home/ops 下

3. 内网段 172.27.0.0/24 目前就这一台机器，资产表(it_assets)里已同步。

                                             —— 信息部 王工 2026-08-20
</pre>
</div>
<?php admin_footer(); ?>
