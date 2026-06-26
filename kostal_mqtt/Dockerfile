FROM php:8.2-cli-alpine

RUN apk add --no-cache curl

WORKDIR /app

COPY kostal.php /app/kostal.php
COPY composer.json /app/composer.json
COPY run.sh /run.sh

RUN chmod +x /run.sh

CMD ["/run.sh"]
