# Laravel × MySQL BBS

[English](README.md) | **日本語**

Laravel 13 と MySQL で作った、シンプルな掲示板(CRUD)です。
投稿はタイトルと本文を持ち、新しい順に表示します。
閲覧は誰でもでき、投稿にはユーザー登録とメールアドレスの確認が必要です。編集と削除は自分の投稿だけできます。

| | 技術 |
|---|---|
| フレームワーク | Laravel 13 / PHP 8.4.1 以上 |
| データベース | MySQL(Eloquent ORM・マイグレーション) |
| ビュー | Blade(レイアウトコンポーネント) |

## 画面

![投稿一覧](docs/images/index.png)

| 投稿詳細 | 新規投稿 | ログイン |
|---|---|---|
| ![投稿詳細](docs/images/show.png) | ![新規投稿](docs/images/create.png) | ![ログイン](docs/images/login.png) |

| ユーザー登録 | メールアドレスの確認 |
|---|---|
| ![ユーザー登録](docs/images/register.png) | ![メールアドレスの確認](docs/images/verify-email.png) |

| パスワード再設定の申し込み | 新しいパスワードの入力 |
|---|---|
| ![パスワード再設定の申し込み](docs/images/forgot-password.png) | ![新しいパスワードの入力](docs/images/reset-password.png) |

### スマートフォン

| トップ | 投稿一覧 | 投稿詳細 | 新規投稿 |
|---|---|---|---|
| ![トップ](docs/images/mobile-index.png) | ![投稿一覧](docs/images/mobile-posts.png) | ![投稿詳細](docs/images/mobile-show.png) | ![新規投稿](docs/images/mobile-create.png) |

## 機能

- 投稿の一覧・詳細・作成・編集・削除
- ユーザー登録・ログイン・ログアウトと、ポリシー(`PostPolicy`)による投稿者本人の確認
- 登録時のメールアドレスの確認と、メールのリンクからのパスワード再設定
- フォームリクエスト(`PostRequest`)による入力チェックと、日本語のエラーメッセージ
- ルートモデルバインディングと名前付きルート
- 投稿の絞り込み検索、削除の確認、完了通知(Lottie アニメーション付き)

## ルート

| メソッド | パス | 内容 | 使える人 |
|---|---|---|---|
| GET | `/` | 投稿の一覧 | 全員 |
| GET | `/posts/{post}` | 投稿の詳細 | 全員 |
| GET | `/posts/create` | 新規投稿フォーム | 確認済み |
| POST | `/posts/store` | 投稿を作成 | 確認済み |
| GET | `/posts/{post}/edit` | 編集フォーム | 投稿者 |
| PATCH | `/posts/{post}/update` | 投稿を更新 | 投稿者 |
| DELETE | `/posts/{post}/destroy` | 投稿を削除 | 投稿者 |
| GET / POST | `/register` | ユーザー登録 | 未ログイン |
| GET / POST | `/login` | ログイン | 未ログイン |
| POST | `/logout` | ログアウト | ログイン中 |
| GET | `/email/verify` | 確認メールの案内 | ログイン中 |
| GET | `/email/verify/{id}/{hash}` | メールアドレスを確認 | ログイン中 |
| POST | `/email/verification-notification` | 確認メールを再送 | ログイン中 |
| GET / POST | `/forgot-password` | 再設定メールの申し込み | 未ログイン |
| GET | `/reset-password/{token}` | 新しいパスワードの入力 | 未ログイン |
| POST | `/reset-password` | パスワードを変更 | 未ログイン |

## 起動方法

PHP 8.4.1 以上、Composer、MySQL 8 が必要です。Node.js でのビルドは不要です。
先に、データベースと専用の MySQL ユーザーを作成してください。

```bash
composer install
cp .env.example .env        # DB_DATABASE・DB_USERNAME・DB_PASSWORD を設定
php artisan key:generate
php artisan migrate
php artisan serve           # http://127.0.0.1:8000
```

テストは `composer test` で実行します。メモリ上の SQLite を使うため、MySQL は不要です。

## メール

初期設定(`MAIL_MAILER=log`)ではメールを送らず、`storage/logs/laravel.log` に書き出します。
手元では、このログにあるリンクを開くと、メールアドレスの確認とパスワードの再設定ができます。

実際に送るには、`.env` で `MAIL_MAILER=smtp` とし、`MAIL_HOST`・`MAIL_PORT`・`MAIL_USERNAME`・`MAIL_PASSWORD`・`MAIL_FROM_ADDRESS` を設定してください。
公開環境では `log` のままにしないでください。メールが届かず誰も投稿できないうえ、再設定用のリンクがログに残ります。

## セキュリティ

- インラインのスクリプトとスタイルを許可しない CSP などのセキュリティヘッダー
- 投稿・編集・削除は、IP アドレスごとに毎分20回まで。ログインは、同じメールアドレスで毎分5回まで
- パスワードのハッシュ化と、ログイン時のセッション ID の再生成
- パスワード再設定のリンクは60分間、1回だけ有効。変更すると、ほかの端末のログインは無効になる
- 入力の文字数制限(タイトル255文字、本文10,000文字)、出力のエスケープ、CSRF 対策
- セッションの暗号化と、`APP_URL` 以外のホスト名の拒否(local 環境を除く)

メールアドレスの確認が済むまでは、閲覧だけできます。確認用のリンクは60分間有効で、登録した本人がログインしているときだけ使えます。
確認機能を付ける前に登録したユーザーも、次に投稿するときに確認が必要です。案内画面から確認メールを送れます。

ログイン機能を付ける前の投稿は、投稿者が「ゲスト」と表示され、誰も編集・削除できません。

公開環境では `APP_ENV=production`、`APP_DEBUG=false` とし、`APP_URL` を実際の URL に合わせてください。
HTTPS の場合は `SESSION_SECURE_COOKIE=true` も設定してください。

## デザインのファイル

CSS・JavaScript・アニメーションは `public/css`・`public/js`・`public/lottie` にあります。
`tools/make_lottie.py` は `public/lottie` の JSON を作り直すスクリプトです。
画面はこれらをまとめた `public/js/lottie-data.js` を読み込むため、こちらも更新してください。

[lottie-web](https://github.com/airbnb/lottie-web) 5.13.0 を MIT License のもとで同梱しています。
