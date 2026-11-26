#!/bin/bash
# db-cache 内网服务器：ops 用户 + sshd + root Redis + cron
# Redis 以 root 运行（历史遗留，配合"未授权 + 写 crontab"考点）
set -e

SSH_USER="${SSH_USER:-ops}"
SSH_PASS="${SSH_PASS:-Ops@Lab2026}"

# 1) 运维账号
if ! id "$SSH_USER" >/dev/null 2>&1; then
    useradd -m -s /bin/bash "$SSH_USER"
fi
echo "${SSH_USER}:${SSH_PASS}" | chpasswd

# 2) flag2（环境变量注入，ops 可读——SSH 与 Redis 两条路径都要能拿到；默认值由 compose 提供）
echo "$FLAG2" > /home/${SSH_USER}/flag_flag2.txt
# 预建 .ssh 目录（Redis 未授权写 authorized_keys 的落点；sshd 以用户身份读，
# 目录必须归用户所有，否则 StrictModes 下读不到 key）
mkdir -p /home/${SSH_USER}/.ssh
chown ${SSH_USER}:${SSH_USER} /home/${SSH_USER}/.ssh
chmod 700 /home/${SSH_USER}/.ssh
chown ${SSH_USER}:${SSH_USER} /home/${SSH_USER}/flag_flag2.txt
chmod 644 /home/${SSH_USER}/flag_flag2.txt

# 3) sshd：仅密钥与密码认证均可，但只监听内网
mkdir -p /run/sshd
sed -i 's/#PermitRootLogin.*/PermitRootLogin no/' /etc/ssh/sshd_config
/usr/sbin/sshd

# 4) Redis 以 root 运行、无认证、全网监听（考点：未授权访问）
redis-server --daemonize yes --bind 0.0.0.0 --protected-mode no

# 5) cron 守护（配合 Redis 写 /var/spool/cron/crontabs/root 反弹）
cron

# 6) 保活 + 进程守护
while true; do
    pgrep -x sshd         >/dev/null || /usr/sbin/sshd
    pgrep -x redis-server >/dev/null || redis-server --daemonize yes --bind 0.0.0.0 --protected-mode no
    pgrep -x cron         >/dev/null || cron
    sleep 30
done
