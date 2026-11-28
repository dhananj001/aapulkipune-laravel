# Aapulki Pune (आपुलकी पुणे) — Bilingual Laravel 13 CMS

Dynamic, bilingual (**Marathi** & **English**) web platform and mobile-friendly Admin CMS for **Aapulki Pune**.

---

## Requirements
- **PHP:** `8.3` – `8.5` (with `pdo_sqlite` / `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`)
- **Composer:** `2.x`

---

## Quick Local Setup

```bash
# 1. Clone the repository and enter the project folder
git clone <your-repo-url> aapulkipune-laravel
cd aapulkipune-laravel

# 2. Install PHP dependencies
composer install

# 3. Create environment file and generate app key
cp .env.example .env
php artisan key:generate

# 4. Create SQLite database (skip if using MySQL in .env)
touch database/database.sqlite

# 5. Run migrations and seed Marathi + English content
php artisan migrate --seed

# 6. Link public storage (required for uploaded logos, gallery & campaign images)
php artisan storage:link

# 7. Start the local development server
php artisan serve
```

---

## URLs & Default Admin Credentials

- **Marathi Site (Default):** `http://127.0.0.1:8000`
- **English Site:** `http://127.0.0.1:8000/en`
- **Photo Gallery (Marathi / English):** `http://127.0.0.1:8000/gallery` and `http://127.0.0.1:8000/en/gallery`
- **Admin CMS Login:** `http://127.0.0.1:8000/admin/login`
  - **Email:** `admin@aapulkipune.org`
  - **Password:** `Aapulki@2026` *(change this before going live)*

---

## Running Automated Tests

```bash
php artisan test
```

---

## Production Deployment Checklist
1. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://aapulkipune.org` in `.env`.
2. If using **MySQL** instead of SQLite, update `DB_CONNECTION=mysql` and `DB_*` credentials in `.env`, then run `php artisan migrate --seed`.
3. Run `php artisan storage:link` on the server.
4. Point the web server (Nginx/Apache) document root to the **`public/`** directory.
5. Run `php artisan optimize` to cache config, routes, and views.
6. Update the default admin password immediately after first login.
