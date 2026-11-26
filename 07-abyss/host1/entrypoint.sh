#!/bin/sh
# 核心备份主机（嵌套 docker 宿主）：dev 账号 + docker 组 + flag4（root-only）
set -e

# flag3（dev 账号可读 —— SSH 登录后即可拿到）
mkdir -p /home/dev
echo "$FLAG3" > /home/dev/flag3.txt
chown dev:dev /home/dev/flag3.txt 2>/dev/null || true
chmod 644 /home/dev/flag3.txt

echo "$FLAG4" > /flag4.txt
chown root:root /flag4.txt
chmod 600 /flag4.txt

adduser -D -s /bin/sh dev 2>/dev/null || true
echo "dev:${HOST1_PASS}" | chpasswd
addgroup dev docker 2>/dev/null || true
addgroup dev root 2>/dev/null || true

mkdir -p /run/sshd /var/run
ssh-keygen -A
echo "dev:${HOST1_PASS}" | chpasswd

# 容器重启后 containerd 可能残留旧 pid/socket，导致 dind 启动超时
rm -f /var/run/docker/containerd/containerd.pid /var/run/docker/containerd/containerd.sock \
      /var/run/docker/containerd/containerd.sock.ttrpc /var/run/docker/containerd/containerd-debug.sock \
      /var/run/docker.sock

(
    n=0
    until docker info >/dev/null 2>&1 || [ "$n" -ge 90 ]; do
        sleep 2
        n=$((n + 1))
    done
    docker load -i /images/busybox.tar 2>/dev/null || true
) &

# 嵌套 dockerd（官方 dind 入口，监听本地 sock）
/usr/local/bin/dockerd-entrypoint.sh &
DOCKER_PID=$!

for i in $(seq 1 90); do
    if docker info >/dev/null 2>&1; then break; fi
    sleep 2
done
[ -S /var/run/docker.sock ] && chgrp docker /var/run/docker.sock && chmod 660 /var/run/docker.sock

# sshd 前台
exec /usr/sbin/sshd -D -e
