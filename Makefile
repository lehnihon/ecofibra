SHELL := /bin/bash

.PHONY: up down restart reset setup seed verify logs wp shell ps

up:
	docker compose up -d db wordpress

down:
	docker compose down

restart:
	docker compose restart

reset:
	docker compose down -v

setup:
	bash bin/setup.sh

seed:
	bash bin/seed.sh

verify:
	bash bin/verify.sh

logs:
	docker compose logs -f --tail=100

wp:
	docker compose run --rm -T wpcli $(ARGS)

shell:
	docker compose run --rm -T --entrypoint sh wpcli

ps:
	docker compose ps
