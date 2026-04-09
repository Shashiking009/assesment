# Deployment Guide (College Domain)

## Infrastructure
- Nginx/Apache reverse proxy -> PHP-FPM workers
- MySQL 8+
- Redis for cache/session/queue
- Supervisor/systemd for queue workers

## Production Steps
1. Upload code and `.env`.
2. Install dependencies: `composer install --no-dev --optimize-autoloader`.
3. Set permissions for `storage/` and `bootstrap/cache/`.
4. Run: `php artisan migrate --force`.
5. Run optimization:
   - `php artisan config:cache`
   - `php artisan route:cache`
   - `php artisan view:cache`
6. Start queue workers:
   - `php artisan queue:work --tries=3 --timeout=120`
7. Enable HTTPS and secure cookies.

## Reliability Controls
- DB binary logging and regular backups.
- Redis persistence enabled.
- Autosave every answer mutation in exam UI.
- Session timeout tuned above max exam duration.
