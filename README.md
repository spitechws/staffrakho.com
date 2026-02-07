# Staff Rakho

## run android app on local
- get local ip v4 using ipconfig
- set local ip with port 8000 in .env file as APP_URL 
- php artisan serve --host=0.0.0.0 --port=8000 

## Setup

-   create database "staffrakho_new"
-   Create ".env" from ".env.example" and update database and other settings needed
-   composer install
-   php artisan migrate:fresh
-   php artisan db:seed DatabaseSeeder
-   php artisan storage:link
-   npm install
-   npm run build
-   php artisan serve
-   browse http://127.0.0.1:8000/
-   Superadmin Login: superadmin@pronero.in / Meta@190712

## Docker Commands

-   docker-compose up -d
-   docker-compose exec php bash
-   docker-compose exec app composer install

## Techstack
- Fontend : Bootstrap(4.1.3) [https://getbootstrap.com/docs/4.1/getting-started/introduction/]

# Docker Setup
- docker-compose up -d --build
- docker-compose exec app composer install
- docker-compose exec app php artisan key:generate
- docker-compose exec app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
- docker-compose exec app chmod -R 775 /var/www/storage /var/www/bootstrap/cache
- docker cp sql/database.sql laravel_db:/database.sql
- docker-compose exec db bash -c 'mysql -u laravel -p secret laravel < /database.sql'

# sonar scanner
- sonar-scanner -Dsonar.token=squ_0e280e5157a0ee1c6a8e676eadc2f67e2918ea9e


# 9 Check container logs
docker exec -it staffrakho-backend cat .env
docker exec -it staffrakho-backend ls -la storage/logs
docker exec -it staffrakho-backend tail -n 200 storage/logs/laravel.log