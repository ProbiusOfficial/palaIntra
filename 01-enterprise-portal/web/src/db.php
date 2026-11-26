<?php
/* 华信科技门户 - 数据库连接（应用账号仅授权 cms 库，无 FILE/全局权限） */
$db = @new mysqli('127.0.0.1', 'appuser', 'App#2026', 'cms');
if ($db->connect_error) {
    die('数据库维护中，请稍后再试');
}
$db->set_charset('utf8mb4');
