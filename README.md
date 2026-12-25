# Job Board

Job board application with a Laravel 11 API and Vue 3/Vite frontend.

## Local development

### Backend

```sh
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8001
```

The local seeder creates demo accounts only in local/testing environments:

- employer@jobboard.demo
- candidate@jobboard.demo
- admin@jobboard.demo
- Password: Demo@12345

Never use demo credentials in production. Configure production secrets through the hosting provider's environment settings, not committed `.env` files.

### Frontend

Open a second terminal:

```sh
cd frontend
cp .env.example .env
npm install
npm run dev
```

For deployment, set `VITE_API_BASE_URL` to the public Laravel API URL ending with `/api`, then build with `npm run build`. Configure `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, database credentials, allowed CORS origins, and any payment/mail credentials in the backend host's environment settings. Do not seed demo users in production.
