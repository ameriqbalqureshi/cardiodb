<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# CardioDb - Cardiac Surgeon Directory & Patient Management System

A comprehensive Laravel application for cardiac surgeons to manage patient records, professional profiles, and connect with colleagues.

## Features

- **User Management**: Role-based access control (Admin, Surgeon, Auditor)
- **Professional Profiles**: Rich surgeon profiles with verification workflow
- **Email Verification**: Secure user registration with email confirmation
- **File Management**: Profile pictures with automatic thumbnail generation
- **Admin Panel**: Complete user management, verification approval, and system configuration
- **Directory**: Browse and search cardiac surgeons by specialty and location

## Quick Start

### Installation

1. **Clone and Install Dependencies**
```bash
composer install
npm install
```

2. **Configure Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Update `.env` with your settings:**
```env
# Database
DB_CONNECTION=mysql
DB_DATABASE=cardiodb
DB_USERNAME=root
DB_PASSWORD=

# Admin User (CHANGE IN PRODUCTION!)
ADMIN_EMAIL=admin@yourdomain.com
ADMIN_NAME="Your Name"
ADMIN_PASSWORD=SecurePassword123!

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

4. **Setup Database**
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

5. **Build Assets**
```bash
npm run build
```

6. **Start Development Server**
```bash
php artisan serve
```

7. **Login**
- Visit: `http://localhost:8000/login`
- Email: Your `ADMIN_EMAIL` from .env
- Password: Your `ADMIN_PASSWORD` from .env

## First Admin User

The admin user is **automatically created** when you run `php artisan db:seed`.

Credentials are pulled from your `.env` file:
- `ADMIN_EMAIL` (default: admin@cardiodb.test)
- `ADMIN_NAME` (default: System Administrator)
- `ADMIN_PASSWORD` (default: password)

### Create Additional Admin Users

Interactive:
```bash
php artisan admin:create
```

Non-interactive:
```bash
php artisan admin:create --email=admin@example.com --name="John Doe" --password=SecurePass123
```

## Documentation

- **[DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)** - Complete deployment instructions
- **[PERMISSIONS.md](PERMISSIONS.md)** - Roles and permissions reference
- **[USER_DELETION_GUIDE.md](USER_DELETION_GUIDE.md)** - Safe user deletion procedures
- **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Recent changes and features

## System Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & NPM

## Tech Stack

- **Framework**: Laravel 12
- **Authentication**: Laravel Breeze
- **Permissions**: Spatie Laravel Permission
- **Image Processing**: Intervention Image
- **Rich Text Editor**: TinyMCE
- **Frontend**: Tailwind CSS, Alpine.js

## Default Roles

- **Admin**: Full system access
- **Surgeon**: Manage own profile and patients
- **Auditor**: Read-only access for compliance

## Security

- Email verification required for new users
- Role-based access control
- Automatic file cleanup on user deletion
- Disabled users cannot login
- Protection against deleting last admin

---

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
