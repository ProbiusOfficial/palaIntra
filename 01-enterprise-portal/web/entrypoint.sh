#!/bin/bash
# 华信门户边界机启动脚本：mariadb -> 初始化数据 -> flag -> apache
set -e

# 1) 启动 MariaDB 并等待就绪
service mariadb start || mysqld_safe --skip-syslog &
for i in $(seq 1 60); do
    if mysqladmin ping --silent 2>/dev/null; then break; fi
    sleep 1
done

# 2) 首次启动导入初始化数据（幂等：重复执行不破坏库；显式 utf8mb4 连接，防止中文按 latin1 入库）
if ! mysql --default-character-set=utf8mb4 -N -e "SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name='cms'" 2>/dev/null | grep -q 1; then
    mysql --default-character-set=utf8mb4 < /opt/init.sql
fi

# 3) flag1（环境变量注入，www-data 可读；默认值由 compose 提供）
echo "$FLAG1" > /var/www/flag_flag1.txt
chown www-data:www-data /var/www/flag_flag1.txt
chmod 644 /var/www/flag_flag1.txt

# 4) 上传目录权限
mkdir -p /var/www/html/uploads
chown www-data:www-data /var/www/html/uploads

# 5) Apache 前台运行
exec apache2-foreground
