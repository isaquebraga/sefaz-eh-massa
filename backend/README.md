# Backend — Sefaz é Massa!

API em Laravel 12 + SQLite. Veja o [README principal](../README.md) para a visão geral do projeto.

## Rodando sem Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Rotas (`/api`)

Todas exigem o header `X-Frontend-Token` (filtro de origem, não é segurança).

| Método | Rota | Acesso |
|---|---|---|
| `POST` | `/login` | público (limite de 10 tentativas/minuto) |
| `GET` | `/impostos` | público |
| `POST` | `/logout`, `GET` `/me` | autenticado |
| `POST` / `PUT` / `DELETE` | `/impostos`, `/impostos/{id}` | autenticado |
| `GET` / `POST` / `PUT` / `DELETE` | `/usuarios`, `/usuarios/{id}` | administrador |

A autenticação usa tokens do Laravel Sanctum (`Authorization: Bearer <token>`).

## Testes

```bash
php artisan test
```
