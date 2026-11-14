# Imagen de desarrollo: PHP + Composer + Node + pnpm.
# El código no se copia: compose.yaml lo monta como volumen en /app.
FROM node:22-bookworm-slim AS node

FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx \
    && npm install -g pnpm@12.10.1

# node_modules y el almacén de pnpm van en volúmenes con nombre. Se crean aquí
# con el UID 1000 para que el usuario sin privilegios pueda escribir en ellos.
RUN mkdir -p /app/node_modules /pnpm-store \
    && chown 1000:1000 /app/node_modules /pnpm-store

WORKDIR /app
