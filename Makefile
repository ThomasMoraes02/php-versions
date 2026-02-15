.PHONY: help up down restart logs test run74 run80 run81 run82 run83 run84 test74 test80 test81 test82 test83 test84 shell74 shell80 shell81 shell82 shell83 shell84

help:
	@echo "PHP Study Project - Comandos Disponíveis"
	@echo ""
	@echo "Containers:"
	@echo "  make up          - Iniciar todos os containers"
	@echo "  make down        - Parar todos os containers"
	@echo "  make restart     - Reiniciar todos"
	@echo ""
	@echo "Exemplos PHP 7.4:"
	@echo "  make run74 file=NOME    - Executar arquivo específico"
	@echo "  make test74            - Listar exemplos disponíveis"
	@echo "  make shell74           - Acessar terminal"
	@echo ""
	@echo "Exemplos PHP 8.0:"
	@echo "  make run80 file=NOME"
	@echo "  make shell80"
	@echo ""
	@echo "Exemplos PHP 8.1:"
	@echo "  make run81 file=NOME"
	@echo "  make shell81"
	@echo ""
	@echo "Exemplos PHP 8.2:"
	@echo "  make run82 file=NOME"
	@echo "  make shell82"
	@echo ""
	@echo "Exemplos PHP 8.3:"
	@echo "  make run83 file=NOME"
	@echo "  make shell83"
	@echo ""
	@echo "Exemplos PHP 8.4:"
	@echo "  make run84 file=NOME"
	@echo "  make shell84"
	@echo ""
	@echo "Exemplo: make run74 file=01_arrow_functions"

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart

logs:
	docker compose logs -f

# PHP 7.4
run74:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run74 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php74/examples/; \
	else \
		docker compose exec php74 php /app/examples/$(file).php; \
	fi

test74:
	@echo "Arquivos disponíveis em php74/examples/:"
	ls -1 php74/examples/

shell74:
	docker compose exec php74 sh

# PHP 8.0
run80:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run80 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php80/examples/; \
	else \
		docker compose exec php80 php /app/examples/$(file).php; \
	fi

test80:
	@echo "Arquivos disponíveis em php80/examples/:"
	ls -1 php80/examples/

shell80:
	docker compose exec php80 sh

# PHP 8.1
run81:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run81 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php81/examples/; \
	else \
		docker compose exec php81 php /app/examples/$(file).php; \
	fi

test81:
	@echo "Arquivos disponíveis em php81/examples/:"
	ls -1 php81/examples/

shell81:
	docker compose exec php81 sh

# PHP 8.2
run82:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run82 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php82/examples/; \
	else \
		docker compose exec php82 php /app/examples/$(file).php; \
	fi

test82:
	@echo "Arquivos disponíveis em php82/examples/:"
	ls -1 php82/examples/

shell82:
	docker compose exec php82 sh

# PHP 8.3
run83:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run83 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php83/examples/; \
	else \
		docker compose exec php83 php /app/examples/$(file).php; \
	fi

test83:
	@echo "Arquivos disponíveis em php83/examples/:"
	ls -1 php83/examples/

shell83:
	docker compose exec php83 sh

# PHP 8.4
run84:
	@if [ -z "$(file)" ]; then \
		echo "Uso: make run84 file=NOME_DO_ARQUIVO"; \
		echo "Exemplos disponíveis:"; \
		ls php84/examples/; \
	else \
		docker compose exec php84 php /app/examples/$(file).php; \
	fi

test84:
	@echo "Arquivos disponíveis em php84/examples/:"
	ls -1 php84/examples/

shell84:
	docker compose exec php84 sh
