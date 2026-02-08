# System Architecture

BiblioSmart is built on the **Laravel** framework, following modern web development best practices.

## Technical Stack
- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade, Vite, Tailwind CSS
- **Authentication:** Laravel Breeze
- **Database:** Relational database (SQL) managed via Eloquent ORM
- **Styling:** Custom CSS and Tailwind utilities

## Key Components

### 1. Controllers
Located in `app/Http/Controllers`, they handle the business logic of the application.
- `Admin/`: Contains controllers for the administrative panel.
- `DashboardController`: Manages user and admin dashboard views.
- `OuvrageController`: Handles book searching and display.

### 2. Models
Located in `app/Models`, they define the data structure and relationships using Eloquent.
- `User`: Extended to handle library-specific attributes like membership type.
- `Ouvrage`: Core model for library books.
- `Emprunt` & `Reservation`: Manage the lifecycle of library interactions.

### 3. Middleware
- `AdminMiddleware`: Restricts access to sensitive administrative routes.
- `Auth`: Standard Laravel authentication middleware.

### 4. Views
The UI is built using Blade templates in `resources/views`.
- `layouts/`: Master layouts for the application.
- `admin/`: Views specific to the admin panel.
- `member/`: Views for the user dashboard.

## Process Flow

### Authentication
The system uses standard Laravel session-based authentication. Users are redirected to their respective dashboards (Admin or Member) upon login based on their `id_type`.

### Asset Pipeline
Assets are bundled using **Vite**. The configuration can be found in `vite.config.js` and `tailwind.config.js`.

---
For database details, see [Database Schema](database.md).
