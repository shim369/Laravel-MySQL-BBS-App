# Laravel × MySQL BBS

[English](README.md) | **日本語**

Laravel 8 と MySQL で作った、シンプルな掲示板(CRUD)です。
投稿はタイトルと本文を持ち、新しい順に表示します。

| | 技術 |
|---|---|
| フレームワーク | Laravel 8 / PHP 7.3 以上または 8 |
| データベース | MySQL(Eloquent ORM・マイグレーション) |
| ビュー | Blade(レイアウトコンポーネント) |

## 機能

- 投稿の一覧・詳細・作成・編集・削除
- フォームリクエスト(`PostRequest`)による入力チェックと、日本語のエラーメッセージ
- ルートモデルバインディングと名前付きルート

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

```bash
composer install
cp .env.example .env        # DB_DATABASE・DB_USERNAME・DB_PASSWORD を設定
php artisan key:generate
php artisan migrate
php artisan serve           # http://127.0.0.1:8000
```
