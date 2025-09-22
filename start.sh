#!/bin/bash

echo "🚀 Starting Math Quiz App with Inertia.js..."

# Tạo thư mục cần thiết
mkdir -p data/mysql data/uploads docker/nginx/sites-enabled

# Tạo symlink cho nginx
ln -sf /etc/nginx/sites-available/laravel.conf /etc/nginx/sites-enabled/laravel.conf

# Build và khởi động containers
docker-compose up --build -d

# Chờ MySQL khởi động
echo "⏳ Waiting for MySQL to start..."
sleep 30

# Cài đặt Laravel dependencies
echo "📦 Installing Laravel dependencies..."
docker-compose exec laravel composer install

# Tạo key cho Laravel
echo "🔑 Generating Laravel key..."
docker-compose exec laravel php artisan key:generate

# Chạy migrations
echo "🗄️ Running database migrations..."
docker-compose exec laravel php artisan migrate

echo "✅ Math Quiz App is ready!"
echo "🌐 Application: http://localhost:8080"
echo "🗄️ Database: localhost:3309"
echo "📊 Redis: localhost:6379"
echo ""
echo "📝 Note: Run 'npm run dev' in current directory for frontend development"
