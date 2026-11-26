FROM vulhub/nacos:1.4.0

COPY entrypoint.sh /entrypoint-flag.sh
RUN chmod +x /entrypoint-flag.sh

EXPOSE 8848
ENTRYPOINT ["/entrypoint-flag.sh"]
