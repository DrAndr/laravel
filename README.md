# Laravel + Nginx + PostgreSQL (Docker)

Fully containerized stack for laravel development:

- PHP 8.3 (FPM)
- Laravel
- Nginx
- PostgreSQL 16
- Xdebug (VS Code)
- Docker Compose

## How to run

```bash
docker compose up -d --build
docker compose exec {folder_name}-app-{index} composer create-project laravel/laravel .
docker compose exec {folder_name}-app-{index} php artisan key:generate
docker compose exec {folder_name}-app-{index} php artisan migrate
```

Run http://localhost:8080
