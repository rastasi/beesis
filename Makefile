.PHONY: start stop dbload

start:
	docker compose up -d

stop:
	docker compose down

dbload:
	docker compose exec -T beesis-db mysql -uroot -ptoor --default-character-set=utf8 database < db/schema.sql
