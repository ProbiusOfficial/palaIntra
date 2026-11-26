FROM vulhub/drupal:8.5.0

# stretch 归档源：反弹/内网探测所需工具（nc 供反弹、python3 供 PTY 升级）
RUN printf 'deb [trusted=yes] http://archive.debian.org/debian stretch main\n' > /etc/apt/sources.list \
    && printf 'Acquire::Check-Valid-Until "false";\n' > /etc/apt/apt.conf.d/99no-check-valid \
    && apt-get update \
    && apt-get install -y --no-install-recommends netcat-openbsd python3 net-tools iproute2 iputils-ping procps less vim-tiny \
    && rm -rf /var/lib/apt/lists/*

# 预装好的站点（sqlite 数据库 + settings.php），首次启动自动铺开
COPY preinstall/ /opt/preinstall/
COPY ops-notes.txt /opt/preinstall/files/ops-notes.txt

COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh

EXPOSE 80
ENTRYPOINT ["/entrypoint-flag.sh"]
