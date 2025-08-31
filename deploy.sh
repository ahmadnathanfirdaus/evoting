#!/bin/bash

# E-Voting App Local Development Script
# Simple setup with SQLite and php artisan serve

set -e

echo "🚀 Starting E-Voting Local Development Setup..."

# Create SQLite database if not exists
if [ ! -f database/database.sqlite ]; then
    echo "📊 Creating SQLite database..."
    touch database/database.sqlite
fi

# Build and start container
echo "🐳 Building Docker container..."
docker-compose build --no-cache

echo "🔧 Starting development server..."
docker-compose up -d

# Wait for container to be ready
echo "⏳ Waiting for container to start..."
sleep 10

# Run Laravel setup commands
echo "🎯 Running Laravel setup..."
docker-compose exec app php artisan key:generate --force
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# Run migrations and seeders
echo "📊 Setting up database..."
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force

echo "✅ Local development setup completed!"
echo ""
echo "📋 Application Information:"
echo "🌐 Web URL: http://localhost:8000"
echo "🗄️  Database: SQLite (database/database.sqlite)"
echo ""
echo "👤 Default Login Accounts:"
echo "� Superadmin: superadmin@evoting.com / password"
echo "� Admin: admin@evoting.com / password"
echo ""
echo "🔧 Useful commands:"
echo "  View logs: docker-compose logs -f app"
echo "  Stop app: docker-compose down"
echo "  Restart: docker-compose restart"
echo "  Shell access: docker-compose exec app bash"
