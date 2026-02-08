# BiblioSmart Features

BiblioSmart is a comprehensive library management solution designed for both administrators and library members.

## User Roles

### 1. Library Member
Members can access a personalized dashboard to manage their interactions with the library.
- **Catalogue Browsing:** Search for books by title, ISBN, author, or category.
- **Loan Management:** View active loans, history, and due dates.
- **Reservations:** Reserve books that are currently unavailable.
- **Profile Management:** Update personal information and view account status.

### 2. Administrator
Administrators have full control over the library's data and operations.
- **Inventory Management:** CRUD operations for books (Ouvrages), editions, authors, and categories.
- **Member Management:** Manage user accounts, membership types, and card numbers.
- **Loan & Return Processing:** Handle the physical checkout and return of library materials.
- **Penalty System:** Automatically or manually issue fines for late returns.
- **Branch Management:** Manage multiple library branches (Succursales).

## Core Capabilities

### Public Catalogue
A user-friendly interface to search the entire library collection. Users can see book availability across different branches before logging in.

### Advanced Reservation System
Members can place reservations on books. The system tracks the status (waiting, ready for pickup, expired) and notifies the member when a book becomes available.

### Fine and Penalty Tracking
Integration with loan records to track late returns. Calculates penalties based on the user type (Student, Faculty, etc.) and allows admins to mark penalties as paid.

### Branch Synchronization
Capability to manage books across multiple physical locations, tracking where each copy (Exemplaire) is located.

---
For technical details, see [Architecture](architecture.md).
