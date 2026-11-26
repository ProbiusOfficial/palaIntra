#!/bin/bash
# 离岛科技边界机：先落 flag，再套出站防火墙，最后起 apache
set -e

# 1) flag1（根目录，www-data 可读；需 RCE 才能拿到）
echo "$FLAG1" > /flag_flag1.txt
chown root:root /flag_flag1.txt
chmod 644 /flag_flag1.txt

# 2) 运行时目录
mkdir -p /var/www/html/runtime
chown -R www-data:www-data /var/www/html/runtime

# 3) 出站防火墙（见 /opt/firewall.rules 留档）
iptables -F OUTPUT 2>/dev/null || true
iptables -X OUTPUT 2>/dev/null || true
iptables-restore /opt/firewall.rules || {
    iptables -P OUTPUT ACCEPT
    echo "[warn] iptables-restore failed, OUTPUT ACCEPT" >&2
}

# 4) Apache 前台
exec apache2-foreground
