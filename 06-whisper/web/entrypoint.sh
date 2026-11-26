#!/bin/bash
# 检索平台边界机：出站防火墙 -> flag -> 降权启动 solr
set -e

# 1) flag1（solr 用户可读 —— JNDI RCE 即可拿到）
echo "$FLAG1" > /flag1.txt
chown solr:solr /flag1.txt 2>/dev/null || true
chmod 644 /flag1.txt

# 2) flag3（root-only，PwnKit 提权后可读）
echo "$FLAG3" > /flag3.txt
chown root:root /flag3.txt
chmod 600 /flag3.txt

# 2.5) 历史隐患：/usr/local/bin 全可写 + cron 以 root 调用其中的维护脚本
mkdir -p /usr/local/bin
chmod 777 /usr/local/bin
mkdir -p /run/crond /etc/cron.d
printf '# 索引清理维护脚本（运维放置，演练环境每分钟执行）
* * * * * root sh /usr/local/bin/clean-index.sh
' > /etc/cron.d/index-clean
chmod 644 /etc/cron.d/index-clean
cron

# 3) 出站防火墙（留档 /opt/firewall.rules）
iptables -F OUTPUT 2>/dev/null || true
iptables-restore /opt/firewall.rules || echo "[warn] iptables-restore failed" >&2

# 4) solr 运行账号（首次创建并赋权）
id -u solr >/dev/null 2>&1 || useradd -m -s /bin/bash solr
mkdir -p /var/solr
chown -R solr:solr /opt/solr /var/solr /flag1.txt 2>/dev/null || true

# 5) 前台启动（降权，走官方 entrypoint 初始化 SOLR_HOME 等）
exec su -s /bin/bash -c "exec env PATH=/opt/solr/bin:/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin bash /docker-entrypoint.sh solr -f -force -p 8983" solr
