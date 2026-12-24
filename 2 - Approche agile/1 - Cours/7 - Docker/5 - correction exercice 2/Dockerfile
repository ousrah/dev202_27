FROM mysql:8.4

ENV MYSQL_ROOT_PASSWORD=123456
ENV MYSQL_DATABASE=ismotest
ENV MYSQL_ROOT_HOST=%

COPY init.sql /docker-entrypoint-initdb.d/