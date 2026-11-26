FROM python:3.11-slim-bookworm

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        curl netcat-openbsd net-tools iproute2 iputils-ping procps \
        unzip less bash; \
    rm -rf /var/lib/apt/lists/*; \
    pip install --no-cache-dir flask==3.0.3

COPY app/ /app/
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh \
    && useradd -m -s /bin/bash appuser \
    && chown -R appuser:appuser /app

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
