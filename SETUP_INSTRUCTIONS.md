# Pharmacy Management - Setup Instructions

## ✅ Phase 1: Completed
All initial setup tasks are complete. The project is ready for development.

## 📋 Current Status

### What's Done:
- ✅ Laravel project created
- ✅ Environment file (`.env`) configured
- ✅ MySQL database configuration set
- ✅ Storage link created
- ✅ Development tools installed:
  - Laravel Debugbar
  - Laravel IDE Helper
  - Laravel Pint
  - Larastan (PHPStan)

### What's Next:

#### Step 1: Create Database
Create the MySQL database manually:
```sql
CREATE DATABASE pharmacy_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or using MySQL command line:
```bash
mysql -u root -p -e "CREATE DATABASE pharmacy_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### Step 2: Update .env Database Credentials (if needed)
Edit `.env` file and update if your MySQL credentials are different:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pharmacy_management
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

#### Step 3: Run Migrations
```bash
php artisan migrate
```

#### Step 4: Start Development Server
```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

---

## 🚀 Or Continue with Phase 2 Setup

If you want to proceed with Phase 2 (Authentication & Authorization) setup:

的高速ًا commands will install required packages:
```bash
composer require laravel/sanctum
composer require spatie/laravel-permission
composer require spatie/laravel-translatable
```

Then continue with Phase 2 tasks from `TASK_BREAKDOWN.md`.

---

## 📝 Available Commands

### Artisan Commands:
- `php artisan serve` - Start development server
- `php artisan migrate` - Run database migrations
- `php artisan migrate:fresh` - Drop all tables and re-run migrations
- `php artisan db:seed` - Seed the database
- `php artisan route:list` - List all routes
- `php artisan make:model` - Create a new model
- `php artisan make:controller` - Create a new controller
- `php artisan make:migration` - Create a new migration

### Development Tools:
- `vendor/bin/pint` - Run Laravel Pint (code formatting)
- `vendor/bin/phpstan analyse` - Run Larastan (static analysis)
- `php artisan ide-helper:generate` - Regenerate IDE helper files
- `php artisan ide-helper:models` - Generate model helpers

---

## 🔧 Troubleshooting

### If you get database connection errors:
1. Make sure MySQL is running
2. Verify database exists
3. Check `.env` file credentials
4. Run `php artisan config:clear`

### If you get storage link errors:
```bash
php artisan storage:link
```

### If you need to regenerate app key:
```bash
php artisan key:generate
```

---

**Note:** There is no `php artisan app:install` command in standard Laravel. 
Use the commands above to set up and run the application.

