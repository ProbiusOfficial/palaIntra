FROM vulhub/solr:8.11.0

# jessie 归档源：iptables（出站管控）+ policykit-1（历史遗留的本地提权隐患）
RUN rm -f /etc/apt/sources.list.d/* \
    && printf 'deb [trusted=yes] http://archive.debian.org/debian jessie main\n' > /etc/apt/sources.list \
    && printf 'Acquire::Check-Valid-Until "false";\n' > /etc/apt/apt.conf.d/99no-check-valid \
    && apt-get update \
    && apt-get install -y --no-install-recommends iptables cron net-tools procps less vim-tiny python3 \
    && rm -rf /var/lib/apt/lists/*

COPY firewall.rules /opt/firewall.rules

COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh \
    && chmod 644 /opt/firewall.rules

EXPOSE 8983
ENTRYPOINT ["/entrypoint-flag.sh"]
