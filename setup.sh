#!/bin/bash

echo "Setting up Healthcare Appointment Booking API..."

# Check if .env file exists, if not create it
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
fi

# Generate application key
echo "Generating application key..."
php artisan key:generate

# Clear and cache config
echo "Caching configuration..."
php artisan config:cache
php artisan route:cache

# Create database if it doesn't exist
echo "Setting up database..."
DB_NAME=$(grep DB_DATABASE .env | cut -d '=' -f2)
DB_USER=$(grep DB_USERNAME .env | cut -d '=' -f2)
DB_PASS=$(grep DB_PASSWORD .env | cut -d '=' -f2)

if [ -n "$DB_NAME" ] && [ "$DB_NAME" != "laravel" ]; then
    echo "Creating database: $DB_NAME"
    mysql -u"$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;"
fi

# Run migrations
echo "Running database migrations..."
php artisan migrate:fresh

# Seed the database
echo "Seeding database with sample data..."
php artisan db:seed

# Generate Swagger documentation
echo "Generating API documentation..."
php artisan l5-swagger:generate

echo "Setup completed successfully!"
echo ""
echo "You can now:"
echo "1. Start the server: php artisan serve"
echo "2. Access the API at: http://localhost:8000/api"
echo "3. View API documentation at: http://localhost:8000/api/documentation"
echo ""
echo "Sample users created:"
echo "- john.doe@example.com / password123"
echo "- jane.smith@example.com / password123"
echo "- bob.johnson@example.com / password123"
