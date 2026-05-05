# Kilimanjaro Event Booking

Production-ready Laravel 10 application shell for a multi-tenant event booking system.

## Setup

```bash
composer install --no-dev --optimize-autoloader
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Default seeded admin credentials come from `.env`:

```text
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password
```

Change these before deploying.

## Production Notes

- Point the web server document root to `public`.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and a real `APP_KEY`.
- Use PostgreSQL for the FRD target architecture.
- Run a queue worker for notifications: `php artisan queue:work`.
- Schedule Laravel cron: `* * * * * php /path/to/artisan schedule:run`.
