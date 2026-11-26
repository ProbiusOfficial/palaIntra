FROM mysql:5.7

COPY initdb.sh /docker-entrypoint-initdb.d/initdb.sh
RUN chmod +x /docker-entrypoint-initdb.d/initdb.sh

EXPOSE 3306
