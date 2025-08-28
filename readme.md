# IC-Card を使ったアプリ認証システム

## 概要

1. ブラウザで Web アプリケーションを起動して、認証待ちになる
2. IC-Card リーダーに IC-Card をセットする
3. IC-Card リーダーが IC-Card を読み取り、UID を認証サーバーに送信する
4. 認証サーバーが UID を確認し、認証結果を Web アプリケーションに送信する（あるいは Web アプリケーションがポーリングする）
5. Web アプリケーションが認証結果に応じて、ログイン成功または失敗の画面を表示する

## システム構成

- src/
    - iccard-pi-reader: IC-Card リーダー
        - Windows 環境で python スクリプトを動かす
        - Raspberry Pi 上で Python スクリプトを動かす
    - iccard-pi-webapi: 認証サーバー
        - Laravel を使用して REST API を実装
        - UID を受け取り、認証を行う
        - Web アプリからポーリングを受け付ける
        - 認証情報を Web アプリに送信する
    - iccard-pi-client: Web アプリケーション
        - React を使用してフロントエンドを実装
        - アクセス時に認証待ち画面を表示
        - 認証結果に応じて、ログイン成功または失敗の画面を表示
        - ログイン以降は、通常の Web アプリケーションとして動作

## 開発環境

- .venv
    - Python 3.x
- Laravel
    - PHP 8.x
    - Composer
    - Sail

## 設計

### openapi

iccard-pi-reader から iccard-pi-webapi へのリクエスト
- /api/auth/login
  - POST
  - Request Body: { "uid": "string", "timestamp": "string", "reader-id": "string" }
  - Response: { "status": "success" | "error", "message": "string" }

iccard-pi-client から iccard-pi-webapi へのリクエスト（1分ほどポーリング）
- /api/auth/status
  - GET
  - Response: { "status": "authenticated" | "unauthenticated", "uid": "string", "reader-id": "string", "timestamp": "string", 
        "user": { "id": "number", "name": "string", "email": "string" } | null }

## 簡単な使い方

1. iccard-pi-webapi のセットアップ
   - `.env` ファイルを作成し、データベース接続情報を設定
   - `composer install` を実行して依存関係をインストール
   - `php artisan migrate` を実行してデータベースをセットアップ
   - `php artisan serve` を実行してサーバーを起動
2. iccard-pi-reader のセットアップ
   - `.env` ファイルを作成し、API のベース URL とリーダー ID を設定
   - 必要な Python ライブラリをインストール
   - スクリプトを実行してリーダーを起動
3. iccard-pi-client のセットアップ
   - `.env` ファイルを作成し、API のベース URL を設定
   - 必要な Node.js ライブラリをインストール
   - アプリケーションを起動
4. 動作確認
   - 各コンポーネントが正しく連携しているか確認
   - IC-Card をリーダーにかざして認証フローをテスト

## Author

Tomoaki Masuda

## ライセンス

MIT License

