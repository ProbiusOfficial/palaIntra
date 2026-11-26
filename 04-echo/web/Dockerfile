FROM vulhub/tomcat:8.5.19

# CVE-2017-12615：默认 servlet readonly=false（历史遗留配置）
RUN sed -i 's|<init-param>|<init-param><param-name>readonly</param-name><param-value>false</param-value></init-param><init-param>|' conf/web.xml

# stretch 已归档：使用 archive.debian.org（签名过期 trusted=yes；去掉不存在的子仓）
RUN printf 'deb [trusted=yes] http://archive.debian.org/debian stretch main\n' > /etc/apt/sources.list \
    && printf 'Acquire::Check-Valid-Until "false";\n' > /etc/apt/apt.conf.d/99no-check-valid \
    && apt-get update \
    && apt-get install -y --no-install-recommends curl netcat-openbsd net-tools iproute2 iputils-ping procps mysql-client less vim-tiny \
    && rm -rf /var/lib/apt/lists/*

RUN rm -rf webapps/*
COPY src/ webapps/ROOT/

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 8080
ENTRYPOINT ["/entrypoint.sh"]
