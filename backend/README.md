# Backend – Laravel 11 (API CRUD Contratos)

API REST desarrollada con **Laravel 11** + **MySQL**, siguiendo principios SOLID, validación en servidor, paginación y soft delete.

---

## ✅ Requisitos
- PHP 8.1+
- Composer
- MySQL 8+ (o MariaDB)
- Windows 11 (validado en local)

---

## ✅ Configuración

1️⃣ Crear archivo `.env` desde la plantilla:
```bash
cp .env.example .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=contracts_db
DB_USERNAME=root
DB_PASSWORD=
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
