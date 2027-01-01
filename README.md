# タスク管理アプリ

タスクをカテゴリで分類し、タグ付け・ランキング・公開 API を備えた Laravel アプリケーションです。

## 動作環境

- Docker / Docker Compose（Laravel Sail）
- PHP 8.3 / Laravel 10 / MySQL 8

※ Windows をお使いの場合は WSL2 の利用を推奨します。Apple Silicon の Mac でプラットフォームエラーが出る場合は、`compose.yaml` の該当サービスに `platform: linux/amd64` を追記してください。

## 環境構築手順

1. リポジトリをクローンする

   ```bash
   git clone git@github.com:yoko-bessho/task-app.git
   cd task-app
   ```

2. `.env` を用意し、データベース接続情報を編集する

   ```bash
   cp .env.example .env
   ```

   ```
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=task_app
    DB_PASSWORD=your_password
   ```

3. 依存パッケージをインストールする（初回は `vendor` がないため Docker 経由で実行）

   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php82-composer:latest \
       composer install --ignore-platform-reqs
   ```

4. コンテナを起動する

   ```bash
   ./vendor/bin/sail up -d
   ```

5. アプリケーションキーを生成する

   ```bash
   ./vendor/bin/sail artisan key:generate
   ```

6. マイグレーションと初期データを投入する

   ```bash
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

7. フロントエンドをビルドする

   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run dev
   ```

8. ブラウザで http://localhost にアクセスする

## 開発環境 URL

- アプリケーション: http://localhost
- phpMyAdmin: http://localhost:8080

## テストの実行

```bash
./vendor/bin/sail artisan test
./vendor/bin/sail artisan test --coverage --min=60
```

## 公開 API エンドポイント

| メソッド | パス | 概要 |
|----------|------|------|
| GET | `/api/v1/tasks` | タスク一覧（検索・絞り込み・ページネーション） |
| GET | `/api/v1/tasks/{id}` | タスク詳細 |
| POST | `/api/v1/tasks` | タスク登録 |
| PUT / PATCH | `/api/v1/tasks/{id}` | タスク更新 |
| DELETE | `/api/v1/tasks/{id}` | タスク削除 |

## 機能一覧

- ユーザー認証（登録・ログイン・ログアウト）
- カテゴリの CRUD（タスク件数の表示・削除ガード）
- タスクの CRUD（カテゴリ分類・タグ付け）
- よく使われているタグのランキング
- 所有者だけがタスクを編集・削除できる認可
- 公開 REST API（タスクの CRUD・JSON）

## 使用技術

- PHP 8.3 / Laravel 10.x
- MySQL 8
- Docker / Laravel Sail
- Laravel Fortify（認証）
- Tailwind CSS / Vite
- PHPUnit（自動テスト）

## ER 図

```mermaid
erDiagram
    users ||--o{ tasks : "登録"
    categories ||--o{ tasks : "分類"
    tasks ||--o{ task_tag : ""
    tags ||--o{ task_tag : ""

    users {
        bigint id PK
        string name
        string email UK
    }
    categories {
        bigint id PK
        string name UK
    }
    tags {
        bigint id PK
        string name UK
    }
    tasks {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string title
        string status
        date due_date
    }
    task_tag {
        bigint task_id "PK, FK"
        bigint tag_id "PK, FK"
    }
```