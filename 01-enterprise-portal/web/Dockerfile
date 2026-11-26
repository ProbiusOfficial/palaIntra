FROM php:7.4-apache

# bullseye 源若已归档则切换到 archive.debian.org（保证长期可构建）
RUN set -eux; \
    if ! apt-get update 2>/dev/null; then \
        sed -i 's|deb.debian.org|archive.debian.org|g; s|security.debian.org|archive.debian.org|g' /etc/apt/sources.list; \
        apt-get -o Acquire::Check-Valid-Until=false update; \
    fi; \
    apt-get install -y --no-install-recommends \
        mariadb-server mariadb-client \
        default-mysql-client \
        net-tools iproute2 iputils-ping netcat-openbsd procps curl \
        openssh-client redis-tools sshpass; \
    rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install mysqli pdo_mysql

COPY apache-ctf.conf /etc/apache2/conf-available/ctf.conf
RUN a2enconf ctf

COPY src/ /var/www/html/
COPY init.sql /opt/init.sql
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh \
    && chown -R www-data:www-data /var/www/html \
    && mkdir -p /var/lib/mysql-files

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
