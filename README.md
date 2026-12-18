# Laravel × MySQL BBS

**English** | [日本語](README.ja.md)

A simple bulletin board (CRUD) built with Laravel 13 and MySQL.
Posts have a title and a body, and are listed newest first.
Anyone can read posts. Posting requires an account with a verified email address, and only the author can edit or delete a post.

| | Stack |
|---|---|
| Framework | Laravel 13 / PHP 8.4.1+ |
| Database | MySQL (Eloquent ORM, migrations) |
| Views | Blade (layout component) |

## Screenshots

![Post list](docs/images/index.png)

| Post | New post | Log in |
|---|---|---|
| ![Post](docs/images/show.png) | ![New post](docs/images/create.png) | ![Log in](docs/images/login.png) |

| Sign up | Verify email |
|---|---|
| ![Sign up](docs/images/register.png) | ![Verify email](docs/images/verify-email.png) |

| Forgot password | Reset password |
|---|---|
| ![Forgot password](docs/images/forgot-password.png) | ![Reset password](docs/images/reset-password.png) |

### Mobile

| Top | Post list | Post | New post |
|---|---|---|---|
| ![Top](docs/images/mobile-index.png) | ![Post list](docs/images/mobile-posts.png) | ![Post](docs/images/mobile-show.png) | ![New post](docs/images/mobile-create.png) |

## Features

- List, show, create, edit and delete posts
- Sign up, log in and log out, with a policy (`PostPolicy`) that checks the author
- Email verification on sign-up, and password reset through an emailed link
- Validation with a Form Request (`PostRequest`), with messages in Japanese
- Route model binding and named routes
- Live search, delete confirmation and toasts, with Lottie animations

## Routes

| Method | Path | Description | Access |
|---|---|---|---|
| GET | `/` | Post list | Everyone |
| GET | `/posts/{post}` | Show a post | Everyone |
| GET | `/posts/create` | New post form | Verified |
| POST | `/posts/store` | Create a post | Verified |
| GET | `/posts/{post}/edit` | Edit form | Author |
| PATCH | `/posts/{post}/update` | Update a post | Author |
| DELETE | `/posts/{post}/destroy` | Delete a post | Author |
| GET / POST | `/register` | Sign up | Guests |
| GET / POST | `/login` | Log in | Guests |
| POST | `/logout` | Log out | Logged in |
| GET | `/email/verify` | Verification notice | Logged in |
| GET | `/email/verify/{id}/{hash}` | Verify the email address | Logged in |
| POST | `/email/verification-notification` | Resend the email | Logged in |
| GET / POST | `/forgot-password` | Request a reset email | Guests |
| GET | `/reset-password/{token}` | New password form | Guests |
| POST | `/reset-password` | Change the password | Guests |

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

## Mail

By default (`MAIL_MAILER=log`), mail is not sent but written to `storage/logs/laravel.log`.
For local use, open the links in that log to verify an address or reset a password.

To send mail, set `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` and `MAIL_FROM_ADDRESS` in `.env`.
Do not leave it as `log` in production, because nobody could verify an address to post, and reset links would stay in the log file.

## Security

- Security headers, including a Content Security Policy without inline scripts or styles
- Create, update and delete are limited to 20 requests per minute per IP address, and login to 5 per minute per email address
- Hashed passwords, and a new session ID on login
- Password reset links work once and expire after 60 minutes. Changing the password logs out other devices
- Length limits on input (title 255, body 10,000 characters), escaped output and CSRF protection
- Encrypted sessions, and requests for hosts other than `APP_URL` are rejected outside the local environment

Until the email address is verified, users can only read. Verification links expire after 60 minutes and work only while logged in to that account.
Users who signed up before verification was added must also verify before their next post. They can send the email from the notice page.

Posts created before accounts were added show "ゲスト" (guest) as the author, and nobody can edit or delete them.

In production, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the real URL,
and `SESSION_SECURE_COOKIE=true` when using HTTPS.

## Design files

CSS, JavaScript and animations are in `public/css`, `public/js` and `public/lottie`.
`tools/make_lottie.py` regenerates the JSON files in `public/lottie`.
Pages read `public/js/lottie-data.js`, which bundles those files, so update it as well.

[lottie-web](https://github.com/airbnb/lottie-web) 5.13.0 is included under the MIT License.
