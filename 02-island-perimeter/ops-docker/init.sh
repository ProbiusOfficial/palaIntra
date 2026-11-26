#!/bin/sh
# 容器运维宿主机：落 flag -> 后台等 dockerd 就绪并加载内置 busybox -> 交给官方 dind 入口
set -e

echo "$FLAG3" > /flag
chmod 600 /flag
chown root:root /flag

(
    n=0
    until docker info >/dev/null 2>&1 || [ "$n" -ge 90 ]; do
        sleep 2
        n=$((n + 1))
    done
    docker load -i /images/busybox.tar
    echo "[init-flag] busybox image loaded"
) &

exec /usr/local/bin/dockerd-entrypoint.sh
