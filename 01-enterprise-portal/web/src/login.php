<?php
session_start();
require_once __DIR__ . '/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $stmt = $db->prepare('SELECT id, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    /* 门户后台使用 md5 口令（待升级为 bcrypt） */
    if ($r && md5($p) === $r['password'] && $r['role'] === 'admin') {
        $_SESSION['admin'] = $u;
        header('Location: admin/dashboard.php');
        exit;
    }
    usleep(400000);
    $err = '用户名或密码错误';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head><meta charset="utf-8"><title>员工登录 - 华信科技</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei";background:linear-gradient(120deg,#1f3a5f,#2c5f9e);min-height:100vh;display:flex;align-items:center;justify-content:center}
.box{background:#fff;width:360px;border-radius:10px;padding:36px 34px;box-shadow:0 10px 40px rgba(0,0,0,.25)}
h2{color:#1f3a5f;font-size:20px;margin-bottom:4px}
.sub{color:#98a6b8;font-size:12px;margin-bottom:22px}
input{width:100%;padding:11px;margin:8px 0;border:1px solid #d6dee9;border-radius:5px;font-size:14px}
input:focus{outline:0;border-color:#2c5f9e}
button{width:100%;padding:12px;margin-top:14px;background:#2c5f9e;color:#fff;border:0;border-radius:5px;font-size:15px;cursor:pointer}
button:hover{background:#245087}
.err{color:#c0392b;font-size:13px;margin-top:10px}
.tip{margin-top:18px;color:#a5b1c2;font-size:11px;text-align:center}
</style></head>
<body>
<div class="box">
  <h2>华信科技 · 统一办公入口</h2>
  <div class="sub">OA / 门户后台 / 报表系统 账号通用（内网）</div>
  <?php if ($err): ?><div class="err"><?= $err ?></div><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="域账号" required>
    <input name="password" type="password" placeholder="密码" required>
    <button type="submit">登 录</button>
  </form>
  <div class="tip">忘记密码请联系信息部（工位 802 · 内线 8802）</div>
</div>
</body>
</html>
