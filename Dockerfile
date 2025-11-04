# ----------------------------------------------------------------------
# Stage 1: Installazione delle dipendenze Composer (PHP)
# Usiamo php:8.2-cli per coerenza con lo Stage 3 (FPM)
# ----------------------------------------------------------------------
FROM php:8.2-cli as composer_deps

# Installa Composer nello stage
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# NUOVO: Installa Git e Unzip per permettere a Composer di scaricare i pacchetti
# (Git per scaricare da source e Unzip per scaricare da dist)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

COPY composer.json composer.lock ./

# Installa le dipendenze in modo coerente
# --no-dev è fondamentale per l'immagine di produzione
RUN composer install --no-dev --no-interaction --no-plugins --no-scripts --prefer-dist

# ----------------------------------------------------------------------
# Stage 2: Build degli Asset Frontend (Node.js)
# ----------------------------------------------------------------------
FROM node:18-alpine as node_builder

WORKDIR /app
COPY package.json package-lock.json ./
# Installa le dipendenze Node.js
RUN npm install
COPY . .
# Esegue il build per la produzione
RUN npm run build

# ----------------------------------------------------------------------
# Stage 3: Immagine Finale PHP-FPM
# ----------------------------------------------------------------------
FROM php:8.2-fpm-alpine

# Installazione dei pacchetti di sistema necessari
# Lo stage 3 usa Alpine, quindi usiamo 'apk add' qui sotto
RUN apk add --no-cache \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    git \
    postgresql-client \
    # CORREZIONE: Aggiungi postgresql-dev per compilare pdo_pgsql
    postgresql-dev \
    gettext \
    # Rimuovi i pacchetti di sviluppo dopo la compilazione per mantenere l'immagine piccola
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo_pgsql \
    bcmath \
    gd \
    zip \
    intl \
    exif \
    # Pulizia: Rimuovi i pacchetti -dev dopo aver compilato le estensioni
    && apk del postgresql-dev

# Imposta la directory di lavoro
WORKDIR /var/www/html

# Copia il codice PHP e gli asset compilati da stage precedenti
# 1. Copia i file dell'applicazione
COPY . /var/www/html

# 2. Copia le dipendenze Composer dallo Stage 1
COPY --from=composer_deps /app/vendor/ /var/www/html/vendor/

# 3. Copia gli asset compilati dallo Stage 2
# Nota: La cartella 'build' è tipica di Vite
COPY --from=node_builder /app/public/build/ /var/www/html/public/build/

# Configurazione e Permessi
# Non copiare .env in produzione, ma usiamo .env.example come placeholder per il volume
COPY .env.example .env

# Imposta i permessi per le cartelle cache/storage che devono essere scrivibili
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Espone la porta di PHP-FPM
EXPOSE 9000

# Comando per avviare PHP-FPM
CMD ["php-fpm", "-F"]
