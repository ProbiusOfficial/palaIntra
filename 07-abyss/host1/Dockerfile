FROM docker:27-dind

# 备份主机：sshd（口令登录 dev）+ 嵌套 docker.sock（dev 在 docker 组 = 提权隐患）
RUN apk add --no-cache openssh-server openssh-client-common openssh-client-default \
    && apk add --no-cache curl netcat-openbsd net-tools iproute2 iputils-ping procps shadow bash

COPY busybox.tar /images/busybox.tar
COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh

EXPOSE 22
ENTRYPOINT ["/entrypoint-flag.sh"]
