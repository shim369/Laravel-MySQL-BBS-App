# Laravel × MySQL BBS

**English** | [日本語](README.ja.md)

A simple bulletin board (CRUD) built with Laravel 13 and MySQL.
Posts have a title and a body, and are listed newest first.

| | Stack |
|---|---|
| Framework | Laravel 8 / PHP 7.3+ or 8 |
| Database | MySQL (Eloquent ORM, migrations) |
| Views | Blade (layout component) |

## Screenshots

![Post list](docs/images/index.png)

| Post | New post |
|---|---|
| ![Post](docs/images/show.png) | ![New post](docs/images/create.png) |

## Features

- List, show, create, edit and delete posts
- Validation with a Form Request (`PostRequest`), with messages in Japanese
- Route model binding and named routes
- Live search, delete confirmation and toasts, with Lottie animations

## Routes

| Method | Path | Description |
|---|---|---|
| GET | `/` | Post list |
| GET | `/posts/{post}` | Show a post |
| GET | `/posts/create` | New post form |
| POST | `/posts/store` | Create a post |
| GET | `/posts/{post}/edit` | Edit form |
| PATCH | `/posts/{post}/update` | Update a post |
| DELETE | `/posts/{post}/destroy` | Delete a post |

## Getting started

Requires PHP 8.4.1 or later, Composer and MySQL 8. No Node.js build is needed.
Create the database and a MySQL user for it first.

```bash
composer install
cp .env.example .env        # set DB_DATABASE, DB_USERNAME and DB_PASSWORD
php artisan key:generate
php artisan migrate
php artisan serve           # http://127.0.0.1:8000
```

Run the tests with `composer test`. They use in-memory SQLite, so MySQL is not needed.

## Security

- Security headers, including a Content Security Policy without inline scripts or styles
- Create, update and delete are limited to 20 requests per minute per IP address
- Length limits on input (title 255, body 10,000 characters), escaped output and CSRF protection
- Encrypted sessions, and requests for hosts other than `APP_URL` are rejected outside the local environment

There is no login: **anyone who can open the site can edit or delete any post.**
Add authentication before making it public.

In production, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the real URL,
and `SESSION_SECURE_COOKIE=true` when using HTTPS.

## Design files

CSS, JavaScript and animations are in `public/css`, `public/js` and `public/lottie`.
`tools/make_lottie.py` regenerates the JSON files in `public/lottie`.
Pages read `public/js/lottie-data.js`, which bundles those files, so update it as well.

[lottie-web](https://github.com/airbnb/lottie-web) 5.13.0 is included under the MIT License.
