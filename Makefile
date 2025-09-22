.PHONY: help build up down restart logs shell-laravel shell-node shell-mysql install migrate seed

help: ## Hiển thị danh sách lệnh
	@echo "Math Quiz App - Docker Commands"
	@echo "================================"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

build: ## Build tất cả containers
	docker-compose build

up: ## Khởi động tất cả services
	docker-compose up -d

down: ## Dừng tất cả services
	docker-compose down

restart: ## Khởi động lại tất cả services
	docker-compose restart

logs: ## Xem logs của tất cả services
	docker-compose logs -f

logs-laravel: ## Xem logs của Laravel
	docker-compose logs -f laravel


logs-mysql: ## Xem logs của MySQL
	docker-compose logs -f mysql

logs-phpmyadmin: ## Xem logs của phpMyAdmin
	docker-compose logs -f phpmyadmin

shell-laravel: ## Vào shell của Laravel container
	docker-compose exec laravel bash

shell-mysql: ## Vào shell của MySQL container
	docker-compose exec mysql mysql -u laravel -p math_quiz_db

phpmyadmin: ## Mở phpMyAdmin trong browser
	@echo "Mở phpMyAdmin tại: http://localhost:8081"
	@echo "Username: root"
	@echo "Password: root_password"
	@if command -v open >/dev/null 2>&1; then open http://localhost:8081; fi

install: ## Cài đặt dependencies
	docker-compose exec laravel composer install

migrate: ## Chạy database migrations
	docker-compose exec laravel php artisan migrate

seed: ## Chạy database seeders
	docker-compose exec laravel php artisan db:seed

fresh: ## Reset database và chạy migrations + seeders
	docker-compose exec laravel php artisan migrate:fresh --seed

test: ## Chạy tests
	docker-compose exec laravel php artisan test


clean: ## Dọn dẹp containers và volumes
	docker-compose down -v
	docker system prune -f
