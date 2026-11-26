FROM docker:27-dind

COPY busybox.tar /images/busybox.tar
COPY init.sh /init-flag.sh
RUN chmod +x /init-flag.sh

EXPOSE 2375
ENTRYPOINT ["/init-flag.sh"]
