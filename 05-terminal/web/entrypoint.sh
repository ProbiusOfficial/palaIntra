#!/bin/bash
# 离岛开发者社区初始化：铺开预装站点 + flag -> 交回 apache
set -e

# 1) 首次启动铺开预安装的 sqlite 站点（幂等）
mkdir -p /var/www/html/sites/default/files
chown www-data:www-data /var/www/html/sites/default/files

if [ ! -f /var/www/html/sites/default/files/.ht.sqlite ]; then
    cp /opt/preinstall/files/.ht.sqlite /var/www/html/sites/default/files/.ht.sqlite
    chown www-data:www-data /var/www/html/sites/default/files/.ht.sqlite
    chmod 644 /var/www/html/sites/default/files/.ht.sqlite
fi
cp /opt/preinstall/settings.php /var/www/html/sites/default/settings.php
chown www-data:www-data /var/www/html/sites/default/settings.php
chmod 644 /var/www/html/sites/default/settings.php
cp /opt/preinstall/files/ops-notes.txt /var/www/html/sites/default/files/ops-notes.txt
chown www-data:www-data /var/www/html/sites/default/files/ops-notes.txt

# 2) flag1（www-data 可读 —— Drupalgeddon2 即可拿到）
echo "$FLAG1" > /flag1.txt
chown www-data:www-data /flag1.txt
chmod 644 /flag1.txt

# 3) 交回 apache
exec apache2-foreground
