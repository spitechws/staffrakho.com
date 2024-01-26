# Staff Rakho

## Setup

-   create database "staffrakho_new"
-   Create ".env" from ".env.example" and update database and other settings needed
-   composer install
-   php artisan migrate:fresh
-   php artisan db:seed DatabaseSeeder
-   php artisan storage:link
-   npm install
-   npm run build

## Docker Commands

-   docker-compose up -d
-   docker-compose exec php bash
