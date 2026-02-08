<div align="center">

# 📚 BiblioSmart
### *Professional Library Management System*

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![Tailwind](https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

**BiblioSmart** is an advanced, full-stack library management solution built with modern technologies to streamline library operations, enhance user experience, and ensure robust data management.

[Explore Documentation](docs/getting-started.md) · [Report Bug](https://github.com/Soulaymane01/BiblioSmart/issues) · [Request Feature](https://github.com/Soulaymane01/BiblioSmart/issues)

</div>

---

## 🚀 Quick Start

Get BiblioSmart up and running in minutes:

```bash
# Clone the project
git clone https://github.com/Soulaymane01/BiblioSmart.git

# Install dependencies
composer install && npm install

# Setup environment
cp .env.example .env && php artisan key:generate

# Migrate and Seed
php artisan migrate --seed

# Build and Run
npm run build && php artisan serve
```

---

## ✨ Key Features

- **Intuitive Member Dashboard:** Manage loans, reservations, and profile effortlessly.
- **Powerful Admin Panel:** Complete control over inventory, users, branches, and penalties.
- **Real-time Availability:** Smart tracking of physical book copies across branches.
- **Automated Penalties:** Integrated fine calculation system for late returns.
- **Public Catalogue:** SEO-friendly book search and detailed views.

---

## 📖 Detailed Documentation

| Guide | Description |
|---|---|
| 🏁 **[Getting Started](docs/getting-started.md)** | Prerequisites, Installation, and Setup steps. |
| ✨ **[Features](docs/features.md)** | Deep dive into Member and Admin capabilities. |
| 🏗️ **[Architecture](docs/architecture.md)** | Technical stack, project structure, and patterns. |
| 🗄️ **[Database](docs/database.md)** | Schema details, relationships, and custom views. |
| 🤝 **[Contributing](docs/contributing.md)** | Guidelines for development and PRs. |

---

## 🛠️ Tech Stack

- **Framework:** [Laravel 12](https://laravel.com)
- **Frontend:** [Blade](https://laravel.com/docs/blade), [Tailwind CSS](https://tailwindcss.com), [Vite](https://vitejs.dev)
- **Database:** MySQL / PostgreSQL / SQLite
- **Authentication:** [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)
- **Testing:** [Pest PHP](https://pestphp.com)

---

## 📄 License

This project is open-sourced under the [MIT license](LICENSE).

---

<p align="center">
  Built with ❤️ by the soulaymane01
</p>