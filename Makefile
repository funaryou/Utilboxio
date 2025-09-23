.PHONY: up build down %-bash



up:
	@docker compose up -d

build:
	@docker compose build

down:
	@docker compose down

%-bash:
	@docker compose exec -it $* bash

start:
	@docker compose build
	@docker compose up

