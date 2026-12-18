# Laravel × MySQL BBS

[English](README.md) | **日本語**

Laravel 13 と MySQL で作った、シンプルな掲示板(CRUD)です。
投稿はタイトルと本文を持ち、新しい順に表示します。

| | 技術 |
|---|---|
| フレームワーク | Laravel 8 / PHP 7.3 以上または 8 |
| データベース | MySQL(Eloquent ORM・マイグレーション) |
| ビュー | Blade(レイアウトコンポーネント) |

## 画面

![投稿一覧](docs/images/index.png)

| 投稿詳細 | 新規投稿 |
|---|---|
| ![投稿詳細](docs/images/show.png) | ![新規投稿](docs/images/create.png) |

## 機能

- 投稿の一覧・詳細・作成・編集・削除
- フォームリクエスト(`PostRequest`)による入力チェックと、日本語のエラーメッセージ
- ルートモデルバインディングと名前付きルート
- 投稿の絞り込み検索、削除の確認、完了通知(Lottie アニメーション付き)

## ルート

| メソッド | パス | 内容 |
|---|---|---|
| GET | `/` | 投稿の一覧 |
| GET | `/posts/{post}` | 投稿の詳細 |
| GET | `/posts/create` | 新規投稿フォーム |
| POST | `/posts/store` | 投稿を作成 |
| GET | `/posts/{post}/edit` | 編集フォーム |
| PATCH | `/posts/{post}/update` | 投稿を更新 |
| DELETE | `/posts/{post}/destroy` | 投稿を削除 |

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

## セキュリティ

- インラインのスクリプトとスタイルを許可しない CSP などのセキュリティヘッダー
- 投稿・編集・削除は、IP アドレスごとに毎分20回まで
- 入力の文字数制限(タイトル255文字、本文10,000文字)、出力のエスケープ、CSRF 対策
- セッションの暗号化と、`APP_URL` 以外のホスト名の拒否(local 環境を除く)

ログイン機能はありません。**サイトを開ける人は誰でも、すべての投稿を編集・削除できます。**
一般に公開する前に、認証を追加してください。

公開環境では `APP_ENV=production`、`APP_DEBUG=false` とし、`APP_URL` を実際の URL に合わせてください。
HTTPS の場合は `SESSION_SECURE_COOKIE=true` も設定してください。

## デザインのファイル

CSS・JavaScript・アニメーションは `public/css`・`public/js`・`public/lottie` にあります。
`tools/make_lottie.py` は `public/lottie` の JSON を作り直すスクリプトです。
画面はこれらをまとめた `public/js/lottie-data.js` を読み込むため、こちらも更新してください。

[lottie-web](https://github.com/airbnb/lottie-web) 5.13.0 を MIT License のもとで同梱しています。
