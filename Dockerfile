FROM php:8.4-cli-bookworm

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libpq-dev libonig-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --chown=www-data:www-data . .

# Direktori ini dipakai untuk log dan berkas unggahan aplikasi.
RUN mkdir -p \
        /app/storage/logs \
        /app/storage/karyawan/uploads/avatar \
        /app/public/uploads/profil \
        /app/public/uploads/bukti_pembayaran \
    && chown -R www-data:www-data /app/storage /app/public/uploads

ENV PORT=3000 \
    APP_DEBUG=false \
    APP_ERROR_LOG=/dev/stderr \
    PGSSLROOTCERT=/etc/ssl/certs/ca-certificates.crt \
    PHP_CLI_SERVER_WORKERS=2

USER www-data

EXPOSE 3000

# index.php menjadi router untuk URL MVC; berkas statis tetap dilayani langsung.
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT:-3000} -t /app/public /app/public/index.php"]
