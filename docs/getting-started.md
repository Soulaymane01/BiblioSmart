# Getting Started with BiblioSmart

BiblioSmart is a modern, professional library management system built with **Laravel 12**. This guide will help you set up the project on your local machine.

## Prerequisites

Before you begin, ensure you have the following installed:
- **PHP 8.2+**
- **Composer**
- **Node.js & NPM**
- **Database** (SQLite, MySQL, or PostgreSQL)
- **Docker** (Optional, if using Laravel Sail)

## Installation Steps

### 1. Clone the Repository
```bash
git clone https://github.com/Soulaymane01/BiblioSmart.git
cd BiblioSmart
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
Copy the example environment file and generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
Configure your database settings in the `.env` file. Then, run the migrations and seeders:
```bash
php artisan migrate --seed
```

### 5. Build Assets
```bash
npm run build
```

### 6. Start the Application
You can start the development server using:
```bash
php artisan serve
```
Alternatively, if you are using Docker/Sail:
```bash
./vendor/bin/sail up
```

## Quick Commands
- **Run Tests:** `php artisan test`
- **Lint Code:** `composer lint` (if configured)
- **Vite Dev Server:** `npm run dev`

---
For more details on features, see [Features](features.md).
