# Laravel × MySQL BBS

**English** | [日本語](README.ja.md)

A simple bulletin board (CRUD) built with Laravel 8 and MySQL.
Posts have a title and a body, and are listed newest first.

| | Stack |
|---|---|
| Framework | Laravel 8 / PHP 7.3+ or 8 |
| Database | MySQL (Eloquent ORM, migrations) |
| Views | Blade (layout component) |

## Features

- List, show, create, edit and delete posts
- Validation with a Form Request (`PostRequest`), with messages in Japanese
- Route model binding and named routes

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

```bash
composer install
cp .env.example .env        # set DB_DATABASE, DB_USERNAME and DB_PASSWORD
php artisan key:generate
php artisan migrate
php artisan serve           # http://127.0.0.1:8000
```
