DOCKER_COMPOSE=docker compose
DOCKER_COMPOSE_TOOLS=docker compose --profile tools
DOCKER_COMPOSE_ALL=docker compose --profile all
DOCKER_PHP_CONTAINER=php
EXEC_PHP=$(DOCKER_COMPOSE) exec --user=www-data -T $(DOCKER_PHP_CONTAINER)
EXEC_PHP_WITH_TTY=$(DOCKER_COMPOSE) exec --user=www-data $(DOCKER_PHP_CONTAINER)
CONSOLE=$(EXEC_PHP_WITH_TTY) bin/console
COMPOSER=$(EXEC_PHP) composer
PHP_CS_FIXER=$(DOCKER_COMPOSE_TOOLS) run --rm php-cs-fixer
PHPSTAN=$(DOCKER_COMPOSE_TOOLS) run --rm phpstan

prod-%: DOCKER_COMPOSE=docker compose -f compose.prod.yaml
prod-%: DOCKER_COMPOSE_TOOLS=$(DOCKER_COMPOSE)
prod-%: DOCKER_PHP_CONTAINER=php-production

##
###--------------#
###    Docker    #
###--------------#
##
network: ## Create the esv network if it does not exist
	docker network inspect esv >/dev/null 2>&1 || docker network create esv

start: ## Start all containers
	$(DOCKER_COMPOSE) up -d

start-tools: ## Create and start containers from the tools profile
	$(DOCKER_COMPOSE_TOOLS) up -d

start-all: ## Create and start containers from all profiles
	$(DOCKER_COMPOSE_ALL) up -d

stop: ## Stop all containers
	$(DOCKER_COMPOSE_ALL) stop

down: ## Stop and remove containers and networks
	$(DOCKER_COMPOSE_TOOLS) down

down-clean: ## Stop and remove containers, networks and volumes (destructive)
	$(DOCKER_COMPOSE_ALL) down --volumes

pull: ## Pull service images
	$(DOCKER_COMPOSE) pull

sh: ## Connect to php container
	$(EXEC_PHP_WITH_TTY) sh

logs: ## Follow php container logs (since 1s)
	$(DOCKER_COMPOSE) logs -f $(DOCKER_PHP_CONTAINER) --since 1s

bash: sh ## Alias for sh
up: start ## Alias for up

install: compose.override.yaml network start vendor ## Install the project

prod-build: ## Build all production images
	$(DOCKER_COMPOSE) build

prod-start: start ## Start all production containers
prod-sh: sh ## Connect to production php container
prod-logs: logs ## Follow production php container logs (since 1s)
prod-down: down ## Stop and remove production containers and networks

.PHONY: network start start-all stop down down-clean pull sh logs bash up install
.PHONY: prod-build prod-start prod-sh prod-logs prod-down

##
###-----------------#
###    Q&A tools    #
###-----------------#
##

lint-config: ## Lint yaml for config directory
	$(CONSOLE) lint:yaml config

lint-container: ## Ensures that arguments injected into services match type declarations
	$(CONSOLE) lint:container

lint: lint-config lint-container ## Lint containers and yaml files

cs: ## Check php code style
	$(PHP_CS_FIXER) fix --diff --dry-run

fix-cs: ## Fix php code style
	$(PHP_CS_FIXER) fix

phpstan: ## Analyze php code
	$(PHPSTAN) analyse -c phpstan.neon --memory-limit=1G

stan: phpstan ## Alias for phpstan

qa: cs stan composer-validate ## Run all Q&A tools

.PHONY: lint-config lint-container lint cs fix-cs stan phpstan qa

##
###----------------#
###    Composer    #
###----------------#
##

composer-validate: ## Validates composer.json and composer.lock.
	$(COMPOSER) validate

composer-update: ## Upgrades your dependencies to the latest version according to composer.json, and updates the composer.lock file
	$(COMPOSER) update

.PHONY: composer-validate composer-update

##
###----------------------------#
###    Rules based on files    #
###----------------------------#
##

vendor:	composer.lock ## Install dependencies
	$(COMPOSER) install

compose.override.yaml: ## Create compose.override.yaml
	cp compose.override.yaml.dist compose.override.yaml

##
###-------------#
###    Utils    #
###-------------#
##

cc:	## Clear cache
	$(CONSOLE) cache:clear

cc-rm: ## Clear cache by rm -rf
	rm -rf var/cache

profiler: ## Open profiler in browser
	@open http://api.random8.localhost/_profiler/latest > /dev/null 2>&1

.PHONY: cc cc-rm profiler

##
###--------------------#
###    Help & Others   #
###--------------------#
##

.DEFAULT_GOAL := help

help: ## Display help messages from Makefile
	@grep -E '(^[a-zA-Z_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[32m%-20s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'

.PHONY: help
