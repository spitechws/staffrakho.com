# Staff Rakho

## Setup

-   create database "staffrakho_new"
-   import "/sql/base/database.sql" to newly created
-   Create ".env" from ".env.example" and update database and other settings needed
-   composer install
-   php artisan db:seed
-   php artisan db:seed SQLSeeder
-   php artisan storage:link
-   npm install
-   npm run build

## Docker Commands

-   docker-compose up -d
-   docker-compose exec php bash
