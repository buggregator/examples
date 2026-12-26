FROM alpine:3.21.10

RUN apk add --no-cache 'php84=~8.4' 'php84-pdo_sqlite=~8.4' 'php84-pecl-xdebug=~3.4' \
 && ln -sf /usr/bin/php84 /usr/bin/php

COPY xdebug.ini /etc/php84/conf.d/99-xdebug.ini

WORKDIR /app
ENV PHP_CLI_SERVER_WORKERS=4

# Docker Desktop can keep showing an old version of an edited file; listing the folder refreshes it.
HEALTHCHECK --interval=1s --timeout=5s CMD ls -lR /app > /dev/null

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
