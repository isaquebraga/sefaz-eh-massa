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
| `POST` | `/login/visitante` | público (limite de 5 por minuto): cria uma sandbox de demonstração |
| `GET` | `/impostos` | público (com token de visitante, lista os da sandbox) |
| `POST` | `/logout`, `GET` `/me` | autenticado |
| `POST` / `PUT` / `DELETE` | `/impostos`, `/impostos/{id}` | autenticado |
| `GET` / `POST` / `PUT` / `DELETE` | `/usuarios`, `/usuarios/{id}` | administrador ou visitante (na sandbox) |

A autenticação usa tokens do Laravel Sanctum (`Authorization: Bearer <token>`).

## Modo visitante

Implementado em `app/Services/DemoSandbox.php` e `app/Http/Middleware/UseDemoSandbox.php`. Cada login de visitante gera um arquivo SQLite em `storage/app/demo` (ou em `DEMO_PATH`). Esse arquivo é copiado de um banco modelo, que é recriado automaticamente quando surgem migrations novas. As requisições com o token do visitante usam essa cópia. Sandboxes de tokens expirados são removidas a cada novo login de visitante.

## Testes

```bash
php artisan test
```
