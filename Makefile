start:
	cp ./.env.dist ./.env
	docker compose up -d
	@for i in $$(seq 60 -1 1); do \
		for spinner in / - \\ \|; do \
			printf "\r[$$spinner] Ждем бд: %2d сек" $$i; \
			sleep 0.25; \
		done \
	done
	docker compose exec -it php sh -c "php yii migrate/up --interactive=0"