FROM tomcat:8.5-jdk8-temurin-jammy

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        curl netcat-openbsd net-tools iproute2 iputils-ping procps less openssh-client; \
    rm -rf /var/lib/apt/lists/*

RUN rm -rf /usr/local/tomcat/webapps/*
COPY oa-legacy.war /usr/local/tomcat/webapps/ROOT.war
COPY keys/id_rsa /root/.ssh/id_rsa
COPY setup.sh /setup.sh
RUN chmod +x /setup.sh \
    && mkdir -p /root/.ssh \
    && chmod 700 /root/.ssh \
    && chmod 600 /root/.ssh/id_rsa

EXPOSE 8080
ENTRYPOINT ["/setup.sh"]
