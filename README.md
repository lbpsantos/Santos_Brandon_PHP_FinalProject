# School Management System - PHP/Laravel Project

A Laravel-based school management system for managing users, programs, and subjects with role-based access control.

## Prerequisites

- PHP 8.1 or higher
- MySQL Server (via XAMPP)
- Composer
- Node.js (for frontend assets)

## Installation & Setup

### Step 1: Enable PHP Zip Extension

The zip extension is required by Composer for faster package downloads.

1. Open `C:\xampp\php\php.ini`
2. Find the line `;extension=zip` (around line 962)
3. Remove the semicolon to uncomment: `extension=zip`
4. Save the file
5. Restart XAMPP Apache and MySQL services

### Step 2: Install PHP Dependencies

Navigate to the project directory and run:

```bash
composer install
```

### Step 3: Configure Environment Variables

1. Copy the `.env.example` file to `.env`:
   ```bash
   cp .env.example .env
   ```

2. Update `.env` with your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=school
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Generate application key:
   ```bash
   php artisan key:generate
   ```

### Step 4: Create MySQL Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `school`
3. Or run via MySQL CLI:
   ```bash
   mysql -u root -e "CREATE DATABASE school;"
   ```

### Step 5: Run Database Migrations

```bash
php artisan migrate
```

This will create all required tables:
- `users` - User accounts
- `programs` - Academic programs
- `subjects` - Courses/subjects

### Step 6: Seed Database (Optional)

Populate the database with sample data:

```bash
php artisan db:seed
```

### Step 7: Install Frontend Dependencies

```bash
npm install
npm run build
```

### Step 8: Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Project Structure

- **app/** - Application code
  - `Http/Controllers/` - Route controllers
  - `Http/Middleware/` - Custom middleware
  - `Http/Requests/` - Form validation requests
  - `Models/` - Eloquent models
- **config/** - Configuration files
- **database/** - Migrations and seeders
- **resources/views/** - Blade templates
- **routes/** - Application routes
- **storage/** - Session and cache storage
- **public/** - Public assets

## Features

- User management (create, edit, delete users)
- Role-based access control (Admin, Staff, User)
- Program management
- Subject/Course management
- User authentication & session management
- Password change functionality

## Session Configuration

Session timeout is configured in `config/session.php`:
- Default lifetime: 120 minutes
- Configure via `.env`: `SESSION_LIFETIME=120`

## Troubleshooting

### "SQLite database does not exist"
Update `.env` to use MySQL instead of SQLite and run migrations.

### Composer zip extraction errors
Enable the PHP zip extension in `php.ini` as shown in Step 1.

### Database connection errors
Verify MySQL is running in XAMPP and credentials in `.env` are correct.

## Support

For Laravel documentation, visit: https://laravel.com/docs

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
