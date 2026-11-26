#!/bin/bash
# core 核心备份服务器：bkp 账号（仅密钥）+ root cron 备份任务 + flag4
set -e

# 1) 备份运维账号（仅密钥登录）
if ! id bkp >/dev/null 2>&1; then
    useradd -m -s /bin/bash bkp
fi

# 2) 密钥（来自 dmz 跳板的 /root/.ssh/id_rsa）
mkdir -p /home/bkp/.ssh
cp /tmp/authorized_keys /home/bkp/.ssh/authorized_keys
chown -R bkp:bkp /home/bkp/.ssh
chmod 700 /home/bkp/.ssh
chmod 600 /home/bkp/.ssh/authorized_keys

# 3) flag4（root-only，需本地提权）
echo "$FLAG4" > /flag4.txt
chown root:root /flag4.txt
chmod 600 /flag4.txt

# 4) 备份脚本与 cron（隐患：run.sh 全员可写）
chmod 777 /opt/backup/run.sh
mkdir -p /backup /opt/backup
chmod 777 /opt/backup
cat > /etc/cron.d/backup <<'EOF'
# 每分钟执行备份（演练环境加速；生产为每日 02:00）
*/1 * * * * root /opt/backup/run.sh
EOF
chmod 644 /etc/cron.d/backup

# 5) sshd：关闭密码登录与 root 登录
mkdir -p /run/sshd
sed -i 's/#\?PermitRootLogin.*/PermitRootLogin no/' /etc/ssh/sshd_config
sed -i 's/#\?PasswordAuthentication.*/PasswordAuthentication no/' /etc/ssh/sshd_config
/usr/sbin/sshd

# 6) cron
cron

# 7) 守护
while true; do
    pgrep -x sshd >/dev/null || /usr/sbin/sshd
    pgrep -x cron >/dev/null || cron
    sleep 30
done
