# データベース定義書 (DDL)

## 概要

IC-Card認証システムで使用するデータベースのテーブル定義

## データベース情報

- **DBMS**: MySQL 8.0
- **文字セット**: utf8mb4
- **照合順序**: utf8mb4_unicode_ci

## テーブル一覧

### 1. users テーブル

ユーザー情報を管理するテーブル

```sql
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | bigint(20) unsigned | NO | - | ユーザーID（主キー） |
| name | varchar(255) | NO | - | ユーザー名 |
| email | varchar(255) | NO | - | メールアドレス（ユニーク） |
| email_verified_at | timestamp | YES | NULL | メール認証日時 |
| password | varchar(255) | NO | - | パスワード（ハッシュ化） |
| remember_token | varchar(100) | YES | NULL | ログイン維持トークン |
| created_at | timestamp | YES | NULL | 作成日時 |
| updated_at | timestamp | YES | NULL | 更新日時 |

### 2. password_reset_tokens テーブル

パスワードリセットトークンを管理するテーブル

```sql
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| email | varchar(255) | NO | - | メールアドレス（主キー） |
| token | varchar(255) | NO | - | リセットトークン |
| created_at | timestamp | YES | NULL | 作成日時 |

### 3. sessions テーブル

セッション情報を管理するテーブル

```sql
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | varchar(255) | NO | - | セッションID（主キー） |
| user_id | bigint(20) unsigned | YES | NULL | ユーザーID（外部キー） |
| ip_address | varchar(45) | YES | NULL | IPアドレス |
| user_agent | text | YES | NULL | ユーザーエージェント |
| payload | longtext | NO | - | セッションデータ |
| last_activity | int(11) | NO | - | 最終アクティビティ時刻 |

### 4. cache テーブル

キャッシュデータを管理するテーブル

```sql
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| key | varchar(255) | NO | - | キャッシュキー（主キー） |
| value | mediumtext | NO | - | キャッシュ値 |
| expiration | int(11) | NO | - | 有効期限（Unix時刻） |

### 5. cache_locks テーブル

キャッシュロック情報を管理するテーブル

```sql
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| key | varchar(255) | NO | - | ロックキー（主キー） |
| owner | varchar(255) | NO | - | ロック所有者 |
| expiration | int(11) | NO | - | 有効期限（Unix時刻） |

### 6. jobs テーブル

キュージョブを管理するテーブル

```sql
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | bigint(20) unsigned | NO | - | ジョブID（主キー） |
| queue | varchar(255) | NO | - | キュー名 |
| payload | longtext | NO | - | ジョブデータ |
| attempts | tinyint(3) unsigned | NO | - | 試行回数 |
| reserved_at | int(10) unsigned | YES | NULL | 予約時刻 |
| available_at | int(10) unsigned | NO | - | 実行可能時刻 |
| created_at | int(10) unsigned | NO | - | 作成時刻 |

### 7. job_batches テーブル

バッチジョブを管理するテーブル

```sql
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | varchar(255) | NO | - | バッチID（主キー） |
| name | varchar(255) | NO | - | バッチ名 |
| total_jobs | int(11) | NO | - | 総ジョブ数 |
| pending_jobs | int(11) | NO | - | 待機中ジョブ数 |
| failed_jobs | int(11) | NO | - | 失敗ジョブ数 |
| failed_job_ids | longtext | NO | - | 失敗ジョブID一覧 |
| options | mediumtext | YES | NULL | オプション |
| cancelled_at | int(11) | YES | NULL | キャンセル時刻 |
| created_at | int(11) | NO | - | 作成時刻 |
| finished_at | int(11) | YES | NULL | 完了時刻 |

### 8. failed_jobs テーブル

失敗したジョブを管理するテーブル

```sql
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | bigint(20) unsigned | NO | - | 失敗ジョブID（主キー） |
| uuid | varchar(255) | NO | - | UUID（ユニーク） |
| connection | text | NO | - | 接続情報 |
| queue | text | NO | - | キュー名 |
| payload | longtext | NO | - | ジョブデータ |
| exception | longtext | NO | - | 例外情報 |
| failed_at | timestamp | NO | CURRENT_TIMESTAMP | 失敗日時 |


### 7. user_iccard 

ユーザーとIC-Cardの関連情報を管理するテーブル

```sql
CREATE TABLE `user_iccard` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `iccard_uid` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_iccard_iccard_uid_unique` (`iccard_uid`),
  KEY `user_iccard_user_id_index` (`user_id`),
  KEY `user_iccard_iccard_uid_index` (`iccard_uid`),
  CONSTRAINT `user_iccard_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| カラム名 | データ型 | NULL許可 | デフォルト値 | 説明 |
|----------|----------|----------|-------------|------|
| id | bigint(20) unsigned | NO | - | ユーザーIC-CardID（主キー） |
| user_id | bigint(20) unsigned | NO | - | ユーザーID（外部キー） |
| iccard_uid | varchar(255) | NO | - | IC-CardのUID |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 作成日時 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 更新日時 |
| deleted_at | timestamp | YES | NULL | 削除日時（ソフトデリート） |


## インデックス一覧

| テーブル名 | インデックス名 | カラム | タイプ |
|------------|---------------|--------|--------|
| users | PRIMARY | id | PRIMARY KEY |
| users | users_email_unique | email | UNIQUE |
| password_reset_tokens | PRIMARY | email | PRIMARY KEY |
| sessions | PRIMARY | id | PRIMARY KEY |
| sessions | sessions_user_id_index | user_id | INDEX |
| sessions | sessions_last_activity_index | last_activity | INDEX |
| cache | PRIMARY | key | PRIMARY KEY |
| cache_locks | PRIMARY | key | PRIMARY KEY |
| jobs | PRIMARY | id | PRIMARY KEY |
| jobs | jobs_queue_index | queue | INDEX |
| job_batches | PRIMARY | id | PRIMARY KEY |
| failed_jobs | PRIMARY | id | PRIMARY KEY |
| failed_jobs | failed_jobs_uuid_unique | uuid | UNIQUE |
| user_iccard | PRIMARY | id | PRIMARY KEY |
| user_iccard | user_iccard_iccard_uid_unique | iccard_uid | UNIQUE |
| user_iccard | user_iccard_user_id_index | user_id | INDEX |
| user_iccard | user_iccard_iccard_uid_index | iccard_uid | INDEX |




## 備考

- このDDLはLaravel 11のデフォルトマイグレーションファイルに基づいて作成されています
- IC-Card認証システム固有のテーブル（IC-Card情報、認証ログ等）は別途追加予定です
- 文字コードはutf8mb4を使用し、日本語対応済みです
