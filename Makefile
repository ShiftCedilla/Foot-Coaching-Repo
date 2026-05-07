.PHONY: up down build logs shell cc

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build php

start: build up
	@echo "Application disponible sur http://localhost:8000"

logs:
	docker compose logs -f php

shell:
	docker compose exec php bash

cc:
	docker compose exec php php bin/console cache:clear
