<?php
require_once __DIR__ . '/common.php';
$CREDS = ['admin' => 'Island#Lab2026ops', 'zhang.z' => 'Zz#Lab2024', 'chen.l' => 'Blue#Lab2026!'];
$msg = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if (($CREDS[$u] ?? null) === $p) {
        $_SESSION['oa'] = $u;
        header('Location: portal.php');
        exit;
    }
    usleep(500000); // 登录失败延时，防爆破
    $msg = '用户名或密码错误';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head><meta charset="utf-8"><title>登录 - 离岛 OA 协同办公</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei";background:linear-gradient(120deg,#0f4c75,#14709e);min-height:100vh;display:flex;align-items:center;justify-content:center}
.panel{display:flex;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 12px 50px rgba(0,0,0,.3);max-width:760px;width:90%}
.left{background:#0f4c75;color:#fff;padding:44px 38px;width:46%}
.left h1{font-size:24px;margin-bottom:10px}
.left p{color:#a9cbe0;font-size:13px;line-height:1.9}
.right{padding:44px 40px;flex:1}
h2{color:#0f4c75;font-size:20px;margin-bottom:20px}
input{width:100%;padding:11px;margin:8px 0;border:1px solid #d3dee6;border-radius:5px;font-size:14px}
input:focus{outline:0;border-color:#14709e}
button{width:100%;padding:12px;margin-top:16px;background:#14709e;color:#fff;border:0;border-radius:5px;font-size:15px;cursor:pointer}
.err{color:#c0392b;font-size:13px;margin-top:10px}
.tip{margin-top:16px;color:#9db2c2;font-size:11px}
</style></head>
<body>
<div class="panel">
  <div class="left">
    <h1>离岛 OA</h1>
    <p>协同办公平台 v3.1<br>公告 / 审批 / 通讯录 / 工单<br><br>本系统仅限公司内网访问，外部网络无法连接。账号由信息部统一开通。</p>
  </div>
  <div class="right">
    <h2>账号登录</h2>
    <?php if ($msg): ?><div class="err"><?= $msg ?></div><?php endif; ?>
    <form method="post">
      <input name="username" placeholder="OA 账号" required>
      <input name="password" type="password" placeholder="密码" required>
      <button type="submit">登 录</button>
    </form>
    <div class="tip">登录异常请联系信息部 内线 8800</div>
  </div>
</div>
</body>
</html>
