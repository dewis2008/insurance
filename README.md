# Insurance

Insurance is a Laravel 12 web application for managing vehicle and owner records. Visitors can browse the owner and vehicle lists. Administrators can add, edit, and delete records, and assign vehicles to owners.

## Requirements

- PHP 8.2 or newer in the 8.x series, with PDO SQLite enabled
- Composer
- Node.js 20.19+ in the 20.x series or 22.12+, with npm

## Local setup

Run these commands from a fresh clone.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
php artisan serve
```

Open [the application](http://127.0.0.1:8000). Browse [owners](http://127.0.0.1:8000/owners) or [vehicles](http://127.0.0.1:8000/cars). Run `npm run dev` in a second terminal if you want Vite to reload frontend changes as you work.

## Administrator access

Register a local account, then promote that account using Laravel Tinker. Replace the example email with the address you registered.

```sh
php artisan tinker
```

```php
\App\Models\User::where('email', 'you@example.com')->firstOrFail()->update(['type' => 'admin']);
```

## Tests

```sh
composer test
```

The feature tests use an in-memory SQLite database and cover owner management, vehicle management, and access control.
