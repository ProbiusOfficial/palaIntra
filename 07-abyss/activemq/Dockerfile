FROM vulhub/activemq:5.17.3

RUN apt-get update \
    && apt-get install -y --no-install-recommends iptables curl netcat-openbsd net-tools iproute2 iputils-ping procps python3-minimal openssh-client sshpass less vim-tiny \
    && rm -rf /var/lib/apt/lists/*

COPY firewall.rules /opt/firewall.rules
COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh && chmod 644 /opt/firewall.rules

EXPOSE 61616 8161
ENTRYPOINT ["/entrypoint-flag.sh"]
