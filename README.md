# ShuttleSync

[![Tests](https://github.com/irtazaiqbal/ShuttleSync/actions/workflows/tests.yml/badge.svg)](https://github.com/irtazaiqbal/ShuttleSync/actions/workflows/tests.yml)

A campus shuttle booking system. Students request a seat on a bus, and admins approve requests and manage buses, drivers and routes.

![Student dashboard](docs/student.png)

| Admin dashboard | Approving requests |
|---|---|
| ![Admin](docs/admin.png) | ![Approvals](docs/approvals.png) |

## Features

**Students** register with an email code, see buses with live seat counts, request a seat, follow its status and cancel.

**Admins** approve or reject requests, and add, edit or delete buses and drivers.

**Behind the scenes**
- Student and admin pages are separated by role on the server
- Seats are updated inside locked database transactions, so the last seat cannot be given away twice
- Email codes are random, stored hashed, expire after 10 minutes and lock after 5 wrong tries

## Run it

You need PHP 8.2+ and Composer.

```bash
git clone https://github.com/irtazaiqbal/ShuttleSync.git
cd ShuttleSync
composer install
cp .env.example .env
php artisan key:generate
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`, then:

```bash
php artisan migrate --seed
php artisan serve
```

This uses SQLite and adds three demo buses. By default, registration emails are written to `storage/logs/laravel.log`, so you can find the code there. Run the tests with `php artisan test`.

Built with PHP, Laravel 12, Blade and SQLite or MySQL.
