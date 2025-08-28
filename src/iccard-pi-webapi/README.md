# iccard-pi-webapi

## 概要

IC-Card を使った認証システムのバックエンド API を提供します。

## 環境構築

1. `.env` ファイルをコピーして作成します。
   ```bash
   cp .env.example .env
   ```

2. 環境変数を設定します。

3. 依存関係をインストールします。
   ```bash
   composer install
   ```

4. アプリケーションキーを生成します。
   ```bash
   php artisan key:generate
   ```

5. マイグレーションを実行します。
   ```bash
   php artisan migrate
   ```

## API エンドポイント

- `POST /api/auth/login`
  - IC-Card の UID を受け取り、認証を行います。

- `GET /api/auth/status`
  - 現在の認証状態を返します。

## 開発

- Laravel Sail を使用して開発環境を構築します。
