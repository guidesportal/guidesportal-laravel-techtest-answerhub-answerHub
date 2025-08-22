
PROJECT_NAME=answer_hub

up:
	docker compose up -d --build


destroy:
	docker compose down -v


test:
	docker exec -it answer_hub-app php artisan test

hidrate:
	docker compose run --rm app php artisan migrate:fresh

fix:
	docker exec -it answer_hub-app php vendor/bin/php-cs-fixer fix
