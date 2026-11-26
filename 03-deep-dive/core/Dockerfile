FROM debian:bookworm-slim

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        openssh-server openssh-client cron net-tools iproute2 iputils-ping procps; \
    rm -rf /var/lib/apt/lists/*

COPY run.sh /opt/backup/run.sh
COPY authorized_keys /tmp/authorized_keys
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh /opt/backup/run.sh

EXPOSE 22
ENTRYPOINT ["/entrypoint.sh"]
