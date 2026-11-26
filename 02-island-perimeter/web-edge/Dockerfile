FROM php:7.2-apache

# bullseye 源若归档则切换（保证长期可构建）
RUN set -eux; \
    if ! apt-get update 2>/dev/null; then \
        sed -i 's|deb.debian.org|archive.debian.org|g; s|security.debian.org|archive.debian.org|g' /etc/apt/sources.list; \
        apt-get -o Acquire::Check-Valid-Until=false update; \
    fi; \
    apt-get install -y --no-install-recommends \
        iptables net-tools iproute2 iputils-ping netcat-openbsd procps curl python3 unzip less; \
    rm -rf /var/lib/apt/lists/*

COPY apache-site.conf /etc/apache2/sites-available/000-default.conf

COPY app/ /var/www/html/
COPY entrypoint.sh /entrypoint.sh
COPY firewall.rules /opt/firewall.rules
RUN chmod +x /entrypoint.sh \
    && chown -R www-data:www-data /var/www/html/public /var/www/html/runtime \
    && chmod 644 /opt/firewall.rules

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
