# Book Management System

A Laravel-based Book Management System built using clean architecture, Laravel Breeze authentication, CRUD functionality, image upload handling, filtering, pagination, and dashboard statistics.

## Features

- User Registration/Login
- Laravel Breeze Authentication
- Book CRUD
- Image Upload
- Image Update/Delete handling
- Price Filtering
- Dashboard
- MySQL Aggregate Query
- Bootstrap UI
- jQuery Tooltip
- Pagination
- Seeder with Dummy Data
- Form Request Validation
- Flash Messages

---

## Technology Stack

- PHP 8.3+
- Laravel 12+
- MySQL
- Bootstrap 5
- jQuery
- Laravel Breeze

---

## Installation

Clone project

```bash
git clone https://github.com/your-username/book-management-system.git
```

Move into directory

```bash
cd book-management-system
```

Install dependencies

```bash
composer install
```

Install frontend dependencies

```bash
npm install
```

Copy environment file

```bash
cp .env.example .env
```

Generate key

```bash
php artisan key:generate
```

Configure database in .env

Run migrations and seeders

```bash
php artisan migrate --seed
```

Create storage link

```bash
php artisan storage:link
```

Run project

```bash
php artisan serve
```

Compile frontend

```bash
npm run build
```

---

## Default Credentials

Email:

test@example.com

Password:

Password@123

---

## Folder Structure

app/
├── Http/
│ ├── Controllers/
│ └── Requests/
│
├── Models/
├── database/
├── resources/views/
├── routes/

---

## Optimization Commands

```bash
php artisan optimize
```

Clear cache

```bash
php artisan optimize:clear
```

---

## Deployment

```bash
composer install --optimize-autoloader --no-dev

php artisan config:cache

php artisan route:cache

php artisan view:cache
```

---

## Author

Jigisha Patel
Senior Laravel Developer
