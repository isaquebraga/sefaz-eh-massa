#!/bin/bash
set -e

DB_PATH="/var/www/html/database/database.sqlite"

echo "Iniciando entrypoint do backend..."

if [ ! -d "vendor" ]; then
  echo "Instalando dependências do Composer..."
  composer install
else
  echo "Dependências do Composer já instaladas."
fi

if [ ! -f ".env" ]; then
  echo "Arquivo .env não encontrado. Criando..."
  cp .env.example .env
  php artisan key:generate
else
  echo "Arquivo .env já existe."
fi

mkdir -p /var/www/html/database

if [ ! -s "$DB_PATH" ]; then
  echo "Banco de dados não encontrado ou vazio. Criando e populando..."
  touch "$DB_PATH"
  php artisan migrate --seed --force
else
  echo "Banco de dados já existe. Aplicando migrations pendentes..."
  php artisan migrate --force
fi

echo "Iniciando servidor Laravel..."
php artisan serve --host=0.0.0.0 --port=8000
