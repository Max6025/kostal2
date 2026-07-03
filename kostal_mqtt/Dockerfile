ARG BUILD_FROM
FROM ${BUILD_FROM}

RUN apk add --no-cache php82 php82-curl php82-json

RUN ln -sf /usr/bin/php82 /usr/bin/php

WORKDIR /app
COPY kostal.php /app/kostal.php
COPY run.sh /run.sh
RUN chmod +x /run.sh

CMD ["/run.sh"]
