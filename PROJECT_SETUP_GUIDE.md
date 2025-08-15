# Healthcare Appointment Booking API - Complete Setup Guide

## Table of Contents
1. [Project Overview](#project-overview)
2. [Prerequisites](#prerequisites)
3. [Installation Steps](#installation-steps)
4. [Environment Configuration](#environment-configuration)
5. [Database Setup](#database-setup)
6. [Swagger/OpenAPI Setup](#swaggeropenapi-setup)
7. [API Documentation](#api-documentation)
8. [Testing](#testing)
9. [Deployment](#deployment)
10. [Troubleshooting](#troubleshooting)

## Project Overview

The Healthcare Appointment Booking API is a comprehensive RESTful API built with Laravel 11 that enables users to book, manage, and cancel healthcare appointments. The system includes user authentication, healthcare professional management, and intelligent appointment scheduling with conflict detection.

### Key Features
- **User Authentication**: Registration, login, and logout with Laravel Sanctum
- **Healthcare Professional Management**: List and manage healthcare professionals
- **Appointment Booking**: Book appointments with double-booking prevention
- **Appointment Management**: View, cancel, and complete appointments
- **Business Logic**: 24-hour cancellation policy and availability checking
- **API Documentation**: Complete Swagger/OpenAPI documentation
- **Database Seeding**: Sample data for testing and development

## Prerequisites

Before you begin, ensure you have the following installed on your system:

### Required Software
- **PHP 8.2+** with the following extensions:
  - BCMath PHP Extension
  - Ctype PHP Extension
  - cURL PHP Extension
  - DOM PHP Extension
  - Fileinfo PHP Extension
  - JSON PHP Extension
  - Mbstring PHP Extension
  - OpenSSL PHP Extension
  - PCRE PHP Extension
  - PDO PHP Extension
  - Tokenizer PHP Extension
  - XML PHP Extension

- **Composer 2.0+** - PHP dependency manager
- **MySQL 8.0+** or **MariaDB 10.5+** - Database server
- **Node.js 18+** and **NPM** - For frontend assets (optional)

### System Requirements
- **Memory**: Minimum 512MB RAM (1GB+ recommended)
- **Storage**: At least 100MB free disk space
- **Network**: Internet connection for package downloads

## Installation Steps

### Step 1: Clone the Repository
```bash
# Clone the repository
git clone <your-repository-url>
cd health_care

# Or if you already have the project
cd /var/www/html/health_care
```

### Step 2: Install PHP Dependencies
```bash
# Install Composer dependencies
composer install --no-dev --optimize-autoloader

# For development environment
composer install
```

### Step 3: Install Node.js Dependencies (Optional)
```bash
# Install NPM packages for frontend assets
npm install

# Build assets for production
npm run build
```

### Step 4: Environment Setup
```bash
# Copy environment configuration file
cp .env.example .env

# Generate application encryption key
php artisan key:generate
```

### Step 5: Configure Environment Variables
Edit the `.env` file with your specific configuration:

```env
# Application Configuration
APP_NAME="Healthcare Appointment Booking API"
APP_ENV=local
APP_KEY=base64:your-generated-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=healthcare_appointments
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail Configuration (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Swagger Configuration
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_UI_DOC_EXPANSION=list
L5_SWAGGER_UI_OPERATIONS_SORTER=alpha
```

### Step 6: Database Setup
```bash
# Create database (if it doesn't exist)
mysql -u your_username -p -e "CREATE DATABASE IF NOT EXISTS healthcare_appointments;"

# Run database migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### Step 7: Generate Swagger Documentation
```bash
# Generate API documentation
php artisan l5-swagger:generate

# Clear and cache configuration
php artisan config:cache
php artisan route:cache
```

### Step 8: Start the Application
```bash
# Start the development server
php artisan serve

# Or use the setup script
chmod +x setup.sh
./setup.sh
```

## Environment Configuration

### Database Configuration
The application supports multiple database drivers:

#### MySQL/MariaDB (Recommended)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=healthcare_appointments
DB_USERNAME=your_username
DB_PASSWORD=your_password
```


### Cache Configuration
```env
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
```
### Database Schema

#### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Healthcare Professionals Table
```sql
CREATE TABLE healthcare_professionals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialty VARCHAR(255) NOT NULL,
    description TEXT,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    license_number VARCHAR(100) UNIQUE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Appointments Table
```sql
CREATE TABLE appointments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    healthcare_professional_id BIGINT UNSIGNED NOT NULL,
    appointment_start_time DATETIME NOT NULL,
    appointment_end_time DATETIME NOT NULL,
    status ENUM('booked', 'completed', 'cancelled') DEFAULT 'booked',
    notes TEXT,
    cancellation_reason TEXT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (healthcare_professional_id) REFERENCES healthcare_professionals(id) ON DELETE CASCADE
);
```

### Sample Data
The seeder creates:
- **5 Healthcare Professionals** across different specialties
- **3 Sample Users** for testing
- **Default Password**: `password123` for all users

## Swagger/OpenAPI Setup

### Package Installation
The project uses `darkaonline/l5-swagger` package for Swagger documentation:

```bash
composer require darkaonline/l5-swagger
```

### Configuration
The Swagger configuration is located in `config/l5-swagger.php`:

```php
return [
    'default' => 'default',
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'Healthcare Appointment Booking API Documentation',
            ],
            'routes' => [
                'api' => 'api/documentation',
            ],
            'paths' => [
                'annotations' => [
                    base_path('app'),
                ],
            ],
        ],
    ],
];
```

### Generating Documentation
```bash
# Generate documentation
php artisan l5-swagger:generate

# Clear cache and regenerate
php artisan config:clear
php artisan l5-swagger:generate
```

### Accessing Documentation
- **Swagger UI**: `http://your-domain/api/documentation`
- **JSON API**: `http://your-domain/docs/api-docs.json`
- **YAML API**: `http://your-domain/docs/api-docs.yaml`

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication Endpoints

#### User Registration
```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2024-01-01T00:00:00.000000Z"
        },
        "token": "1|abc123..."
    }
}
```

#### User Login
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "2|def456..."
    }
}
```

#### User Logout
```http
POST /api/auth/logout
Authorization: Bearer YOUR_TOKEN
```

**Response:**
```json
{
    "status": "success",
    "message": "Logged out successfully"
}
```

### Healthcare Professional Endpoints

#### List All Professionals
```http
GET /api/healthcare-professionals
```

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "name": "Dr. Sarah Johnson",
            "specialty": "Cardiology",
            "description": "Experienced cardiologist with 15+ years of practice",
            "email": "sarah.johnson@healthcare.com",
            "phone": "+1-555-0123",
            "license_number": "MD12345",
            "is_active": true
        }
    ]
}
```

### Appointment Endpoints

#### List User Appointments
```http
GET /api/appointments
Authorization: Bearer YOUR_TOKEN
```

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "healthcare_professional": {
                "id": 1,
                "name": "Dr. Sarah Johnson",
                "specialty": "Cardiology"
            },
            "appointment_start_time": "2024-01-15T10:00:00Z",
            "appointment_end_time": "2024-01-15T11:00:00Z",
            "status": "booked",
            "notes": "Regular checkup"
        }
    ]
}
```

#### Book New Appointment
```http
POST /api/appointments
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "healthcare_professional_id": 1,
    "appointment_start_time": "2024-01-15T10:00:00Z",
    "appointment_end_time": "2024-01-15T11:00:00Z",
    "notes": "Regular checkup"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Appointment booked successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "healthcare_professional_id": 1,
        "appointment_start_time": "2024-01-15T10:00:00Z",
        "appointment_end_time": "2024-01-15T11:00:00Z",
        "status": "booked",
        "notes": "Regular checkup"
    }
}
```

#### Get Appointment Details
```http
GET /api/appointments/{id}
Authorization: Bearer YOUR_TOKEN
```

#### Cancel Appointment
```http
DELETE /api/appointments/{id}
Authorization: Bearer YOUR_TOKEN
```

#### Complete Appointment
```http
PATCH /api/appointments/{id}/complete
Authorization: Bearer YOUR_TOKEN
```

### Error Responses

#### Validation Error
```json
{
    "status": "error",
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

#### Authentication Error
```json
{
    "status": "error",
    "message": "Unauthenticated"
}
```

#### Not Found Error
```json
{
    "status": "error",
    "message": "Appointment not found"
}
```

## Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AppointmentTest.php

# Run tests with coverage
php artisan test --coverage
```

### API Testing with Postman
1. Import the `Healthcare_API.postman_collection.json` file
2. Set up environment variables for base URL and tokens
3. Test each endpoint sequentially

### Manual Testing
```bash
# Test user registration
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Test login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

## Deployment

### Production Environment Setup
```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false

# Optimize for production
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Web Server Configuration

#### Apache (.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/health_care/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### SSL/HTTPS Setup
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d your-domain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

## Troubleshooting

### Common Issues and Solutions

#### 1. Permission Denied Errors
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

#### 2. Database Connection Issues
```bash
# Check database connection
php artisan tinker
DB::connection()->getPdo();

# Test database credentials
mysql -u your_username -p -h your_host
```

#### 3. Swagger Documentation Not Generating
```bash
# Clear all caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Regenerate documentation
php artisan l5-swagger:generate

# Check file permissions
ls -la storage/api-docs/
```

#### 4. Composer Autoload Issues
```bash
# Regenerate autoload files
composer dump-autoload

# Clear composer cache
composer clear-cache
```

#### 5. Migration Errors
```bash
# Reset database
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status

# Rollback specific migration
php artisan migrate:rollback --step=1
```

### Log Files
```bash
# View Laravel logs
tail -f storage/logs/laravel.log

# View web server logs
tail -f /var/log/nginx/error.log
tail -f /var/log/apache2/error.log
```

### Performance Optimization
```bash
# Install OPcache extension
sudo apt install php8.2-opcache

# Configure OPcache in php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

## Support and Resources

### Documentation
- [Laravel 11 Documentation](https://laravel.com/docs/11.x)
- [L5-Swagger Documentation](https://github.com/DarkaOnLine/L5-Swagger)
- [Laravel Sanctum Documentation](https://laravel.com/docs/11.x/sanctum)

### Community
- [Laravel Forums](https://laravel.io/forum)
- [Stack Overflow](https://stackoverflow.com/questions/tagged/laravel)
- [GitHub Issues](https://github.com/laravel/laravel/issues)

### Contact
For technical support or questions:
- **Email**: mlakdawala@aecordigital.com
- **Project Repository**: [Your Repository URL]

---

**Note**: This guide assumes you're working with a Linux/Ubuntu environment. For Windows or macOS, some commands may need to be adjusted accordingly.

**Last Updated**: January 2025
**Version**: 1.0.0 
