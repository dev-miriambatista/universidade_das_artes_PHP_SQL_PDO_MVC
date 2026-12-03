FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libcurl4-openssl-dev \
    && docker-php-ext-install pdo_mysql curl \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY . /app

# A Vercel injeta PORT; o padrão documentado para containers é 80.
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-80} -t public"]
