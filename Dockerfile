FROM php:8.4-cli-bookworm

# System libraries needed to compile PHP extensions (GD, intl, zip, mbstring)
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libfreetype6-dev \
        libzip-dev \
        libicu-dev \
        libonig-dev \
    && rm -rf /var/lib/apt/lists/*

# Extensions required by the application:
# - pdo_mysql: database connection
# - gd (jpeg, webp, freetype): ImageService image resizing
# - mbstring, dom/xml (built-in), fileinfo (built-in): DomPDF reports/receipts
# - zip, intl, bcmath, exif: general Laravel helpers
RUN docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        gd \
        mbstring \
        zip \
        intl \
        bcmath \
        exif

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
