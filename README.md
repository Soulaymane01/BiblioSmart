<div align="center">

# BiblioSmart  
### Smart Library Management System

*A complete web application for managing libraries efficiently and intelligently.*

![Laravel](https://img.shields.io/badge/Laravel-Framework-red)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![Database](https://img.shields.io/badge/Database-PostgreSQL-orange)
![Status](https://img.shields.io/badge/Status-In%20Development-yellow)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

</div>

---

## Overview
**BiblioSmart** is a full-stack **Library Management System** designed to handle the essential operations of a modern library in a structured and scalable way.

Initially developed as an **academic assignment**, this project is being extended as a **portfolio project** to showcase backend development skills, database design, and real-world application architecture using **Laravel**.

---

## Project Vision
The goal of BiblioSmart is to **digitize and centralize** library operations while keeping the system:
- Easy to use
- Reliable
- Maintainable
- Ready for future expansion

It targets **small to medium-sized libraries** that need a clear and efficient way to manage books, members, and loans.

---

## What Makes BiblioSmart Different
This project goes beyond basic CRUD operations by introducing:

- **Smart availability tracking**  
  Book availability updates automatically based on active loans.

- **Complete borrowing history**  
  Full traceability of who borrowed what and when.

- **Role-based access control**  
  Different permissions for administrators and librarians.

- **Clean backend architecture**  
  Built using Laravel best practices (MVC, migrations, seeders).

- **Scalable foundation**  
  Designed to easily support future features like reservations, fines, and analytics.

---

## Core Features
- Book management (add, edit, delete, search)
- Member management
- Borrow & return system
- Loan duration and return validation
- Active & historical loan tracking
- Authentication and authorization

---

## Tech Stack
| Layer        | Technology |
|--------------|------------|
| Backend      | Laravel |
| Language     | PHP 8.1+ |
| Database     | MySQL / PostgreSQL |
| Frontend    | Blade + CSS |
| Auth         | Laravel Authentication |
| Tooling      | Git, GitHub |

---

## Project Structure
```text
app/
 ├── Http/Controllers
 ├── Models
resources/
 ├── views
routes/
 ├── web.php
database/
 ├── migrations
 ├── seeders

---

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.