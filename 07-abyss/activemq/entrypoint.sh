#!/bin/bash
# 消息平台边界机：flag -> 出站防火墙 -> 降权启动 activemq
set -e

echo "$FLAG1" > /flag1.txt
chmod 644 /flag1.txt

id -u amq >/dev/null 2>&1 || useradd -m -s /bin/bash amq
chown -R amq:amq /opt/activemq 2>/dev/null || true
chown amq:amq /flag1.txt

iptables -F OUTPUT 2>/dev/null || true
iptables-restore /opt/firewall.rules || echo "[warn] iptables-restore failed" >&2

exec su -s /bin/bash -c "exec /opt/activemq/bin/activemq console" amq
