FROM redis:6.2

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        openssh-server openssh-client cron ca-certificates \
        net-tools iproute2 iputils-ping netcat-openbsd procps curl; \
    rm -rf /var/lib/apt/lists/*

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 22 6379
ENTRYPOINT ["/entrypoint.sh"]
