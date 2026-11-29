#!/usr/bin/env bash
set -Eeuo pipefail
cd "$(dirname "$0")"
command -v docker >/dev/null || { echo 'Instale Docker e Docker Compose v2.' >&2; exit 1; }
docker compose version >/dev/null
[[ -f .env ]] || cp .env.example .env
# Instalação repetível: não apaga banco, não recria segredo existente.
docker compose build app
docker compose up -d --wait db
docker compose run --rm --no-deps app composer install --no-interaction --prefer-dist
docker compose run --rm --no-deps node sh -ec 'if [ -f package-lock.json ]; then npm ci; else npm install; fi; npm run build'
docker compose run --rm app php bin/console doctrine:migrations:migrate --no-interaction
docker compose up -d app
printf '\nAbra http://localhost:%s (porta padrão: 8080)\n' "$(docker compose port app 8000 | sed 's/.*://')"
