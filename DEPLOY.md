# DirectAdmin Deployment Guide (`aapulkipune.org`)

This project is hosted on DirectAdmin (`https://premium58.manageserver.in:2222/evo/`) with the following directory layout:

- **Laravel root:** `$HOME/domains/aapulkipune.org/laravel`
- **Public web root:** `$HOME/domains/aapulkipune.org/public_html`

---

## Step 1: Create the Deployment Zip (Local)

Never include `.env`, `vendor/`, `node_modules/`, `storage/`, `.git/`, or `database/database.sqlite` in your deploy zip.

### Option A — Zip only files changed since your last deployed commit (Recommended)
```bash
rm -f aapulkipune-laravel-deploy.zip
git diff --name-only --diff-filter=ACMRTUXB <LAST_DEPLOYED_COMMIT> HEAD \
  | grep -Ev '^(\.gitignore|README\.md|DEPLOY\.md|images/|package-lock\.json|tests/)' \
  | xargs zip -r aapulkipune-laravel-deploy.zip
```

### Option B — Zip all application code + public assets (Safe full code refresh)
```bash
rm -f aapulkipune-laravel-deploy.zip
zip -r aapulkipune-laravel-deploy.zip \
  app bootstrap config database/migrations database/seeders lang public resources routes \
  -x "public/storage/*" "public/hot" "public/build/*"
```

### Pre-flight local check (before zipping)
```bash
php artisan view:clear && php artisan view:cache
```
> **Tip:** If you edited `public/assets/css/style.css` or `public/assets/js/main.js`, bump the `?v=...` query string in `resources/views/home.blade.php` / `resources/views/gallery.blade.php` so browsers load the latest file immediately.

---

## Step 2: Upload & Extract in DirectAdmin

1. Log in to DirectAdmin → **System Info & Files → File Manager**.
2. Open `domains/aapulkipune.org/laravel`.
3. Upload `aapulkipune-laravel-deploy.zip`.
4. Right-click `aapulkipune-laravel-deploy.zip` → **Extract** (allow overwriting existing files).
5. Delete `aapulkipune-laravel-deploy.zip` after extraction.

---

## Step 3: Run Temporary Cron Job in DirectAdmin

1. Go to **Advanced Features → Cron Jobs → Create Cron Job**.
2. Set schedule to every minute: `*` `*` `*` `*` `*`
3. Paste the command below:

### Standard update (assets + migrations + cache refresh)
```bash
cp -r $HOME/domains/aapulkipune.org/laravel/public/assets/* $HOME/domains/aapulkipune.org/public_html/assets/ && cd $HOME/domains/aapulkipune.org/laravel && php artisan migrate --force && php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache > $HOME/deploy.log 2>&1
```

### If you also updated `GallerySeeder`
```bash
cp -r $HOME/domains/aapulkipune.org/laravel/public/assets/* $HOME/domains/aapulkipune.org/public_html/assets/ && cd $HOME/domains/aapulkipune.org/laravel && php artisan migrate --force && php artisan db:seed --class=GallerySeeder --force && php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache > $HOME/deploy.log 2>&1
```

*(If `php` is not found in cron's PATH, replace `php` with `/usr/local/bin/php`.)*

---

## Step 4: Verify & Clean Up

1. Wait **1–2 minutes** for the cron job to run once.
2. Open `$HOME/deploy.log` in File Manager and verify there are no errors (`DONE` / `cached successfully`).
3. **Delete the temporary Cron Job** in DirectAdmin so it does not keep running every minute.
4. Delete `$HOME/deploy.log` (optional).

