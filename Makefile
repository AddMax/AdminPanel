DOCKER?=docker
DOCKER_COMPOSE?=docker compose

init: down build up-d composer-install

build:
	docker compose build

down:
	docker compose down -v --remove-orphans

stop:
	docker compose stop

up:
	docker compose up

up-d:
	docker compose up -d

composer-install:
	docker compose run --rm ap-php-fpm composer install

app-cs-fix:
	docker compose run --rm ap-php-fpm composer cs-fix

cache-clear:
	docker compose run --rm ap-php-fpm php bin/console cache:clear

stress-rr:
	make init
	$(DOCKER) run --rm -it -p=8027:8027 -v .:/home/k6 --network=road-local ghcr.io/grafana/xk6-dashboard:latest run k6/roadrunner.js --out 'dashboard=export=roadrunner.report.html&period=5s&port=8027'

stress-one:
	make init
	$(DOCKER) run --rm -it -p=8027:8027 -v .:/home/k6 --network=road-local ghcr.io/grafana/xk6-dashboard:latest run k6/oneRr.js --out 'dashboard=export=roadrunner.report.html&period=5s&port=8027'

dock-mon:
	docker run --name=dockmon --restart unless-stopped -p 8081:443 -v dockmon_data:/app/data -v /var/run/docker.sock:/var/run/docker.sock -e TZ=America/New_York darthnorse/dockmon:latest