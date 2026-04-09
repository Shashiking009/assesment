# College Online Exam Portal (Laravel)

Production-focused, desktop-first Laravel website for college online examinations with student, faculty, and admin roles.

## Features
- Public pages: Home, Login, Registration.
- Student pages: Dashboard, Available Exams, Exam Interface (timer, autosave, palette), Results.
- Faculty pages: Dashboard, Create Exam, Excel Question Upload, Attempts, Result Publishing/Filtering.
- Admin pages: Dashboard, Manage Users, Monitor Exams.
- Strict `.xlsx` question import validation.
- Faculty-controlled result publication.
- RBAC middleware and secure server-side validation.

## Tech Stack
- Laravel MVC (PHP)
- Blade + Bootstrap 5 (desktop-first)
- MySQL
- Redis cache/session (recommended)

## How to Run (Local)
> This repository contains app code and structure. To run it as a full Laravel app, you need normal internet-enabled dependency installation on your machine/server.

### 1) Prerequisites
- PHP 8.2+ with extensions: `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- Composer 2+
- Node.js 20+ and npm
- MySQL 8+
- Redis (recommended)

### 2) Install dependencies
```bash
composer install
npm install
npm run build
```

### 3) Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` values for DB and cache/session:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=exam_portal
DB_USERNAME=root
DB_PASSWORD=secret

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 4) Database + seed
```bash
php artisan migrate
php artisan db:seed --class=RoleSeeder
```

### 5) Storage link for uploads
```bash
php artisan storage:link
```

### 6) Run app
```bash
php artisan serve
```
Open: `http://127.0.0.1:8000`

### 7) Optional queue worker (recommended)
```bash
php artisan queue:work --tries=3 --timeout=120
```

## Concurrency Guidance (500 concurrent students)
- Use Redis for session/cache/queue.
- Enable PHP-FPM + Nginx or Apache event MPM.
- Use DB indexing from migrations + schema SQL.
- Cache hot reads (`exam metadata`, `question counts`, `role maps`).
- Queue heavy tasks (excel parsing large files, analytics snapshots).
- Enable opcache and tune workers (`pm.max_children`) based on RAM.

## Excel Format (strict)
Required columns:
- Question
- Option A
- Option B
- Option C
- Option D
- Correct Answer

Validation:
- No blank values in required fields.
- `Correct Answer` must match one of options.
- Accept only `.xlsx`.

## Deployment Notes
- Apache or Nginx + PHP-FPM + MySQL + Redis.
- `APP_ENV=production`, `APP_DEBUG=false`.
- Run `php artisan config:cache route:cache view:cache`.
- Setup scheduled tasks and queue workers (systemd/supervisor).

## Load Testing
Example with k6 (500 virtual users):
```bash
k6 run tests/load/exam-flow.js
```
Monitor p95 latency, DB CPU, queue lag, and failed request rates.
