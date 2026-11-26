FROM jenkins/jenkins:2.346.3-lts-jdk8

USER root
RUN apt-get update \
    && apt-get install -y --no-install-recommends curl netcat-openbsd net-tools iproute2 iputils-ping procps python3-minimal libcap2-bin gosu \
    && setcap cap_setuid+ep "$(readlink -f /usr/bin/python3)" \
    && rm -rf /var/lib/apt/lists/*

COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh

EXPOSE 8080
ENTRYPOINT ["/entrypoint-flag.sh"]
