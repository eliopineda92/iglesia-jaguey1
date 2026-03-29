FROM php:8.2-cli

# Instala solo librerías necesarias (sin compilar)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng16-16t64 \
    libjpeg62-turbo \
    libfreetype6 \
    && rm -rf /var/lib/apt/lists/*

# Instala extensiones (la mayoría ya vienen precompiladas en la imagen)
RUN docker-php-ext-install -j$(nproc) pdo pdo_mysql bcmath

WORKDIR /app

# Copia archivos
COPY . .

# Crea directorios necesarios
RUN mkdir -p storage/framework/cache storage/logs bootstrap/cache && \
    chmod -R 755 storage bootstrap/cache

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "/app/public"]
