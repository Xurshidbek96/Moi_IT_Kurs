# MoitKurs - Online Course Management System

[![CI](https://github.com/username/moitkurs/workflows/CI/badge.svg)](https://github.com/username/moitkurs/actions)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue.svg)](https://php.net)
[![Laravel Version](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)

MoitKurs is a comprehensive online course management system built with Laravel. It provides a platform for teachers to create and manage courses, and for students (clients) to enroll and participate in these courses.

## 🚀 Features

### For Students (Clients)
- **User Registration & Authentication** - Secure account creation and login
- **Course Browsing** - Browse available courses with search and filtering
- **Course Enrollment** - Enroll in courses and track progress
- **Profile Management** - Manage personal information and preferences
- **Dashboard** - View enrolled courses and progress

### For Teachers
- **Course Creation** - Create and manage courses with rich content
- **Student Management** - View and manage enrolled students
- **Content Upload** - Upload course materials and resources
- **Progress Tracking** - Monitor student progress and engagement
- **Profile Management** - Manage teacher profile and credentials

### For Administrators
- **User Management** - Manage teachers and students
- **Course Oversight** - Monitor and manage all courses
- **System Analytics** - View system statistics and reports
- **Content Moderation** - Review and approve course content

### Technical Features
- **Responsive Design** - Mobile-friendly interface
- **Security** - Built-in security measures and validation
- **File Management** - Secure file upload and management
- **Search & Filtering** - Advanced search capabilities
- **Caching** - Performance optimization with caching
- **Testing** - Comprehensive test coverage
- **CI/CD** - Automated testing and deployment

## 📋 Requirements

- **PHP** >= 8.1
- **Composer** >= 2.0
- **Node.js** >= 16.0
- **MySQL** >= 8.0 or **PostgreSQL** >= 13.0
- **Web Server** (Apache/Nginx)

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/username/moitkurs.git
cd moitkurs
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables

Edit the `.env` file with your configuration:

```env
# Application
APP_NAME="MoitKurs"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moitkurs
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Admin Account
ADMIN_EMAIL=admin@moitkurs.com
ADMIN_PASSWORD=secure_password

# File Upload Settings
MAX_FILE_SIZE=2048
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif

# Security Settings
SESSION_SECURE_COOKIE=false
SESSION_HTTP_ONLY=true
BCRYPT_ROUNDS=12
```

### 5. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE moitkurs;"

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed
```

### 6. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Set Permissions

```bash
# Set storage and cache permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
