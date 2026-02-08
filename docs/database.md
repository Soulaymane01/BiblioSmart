# Database Documentation

BiblioSmart uses a robust relational database schema to manage the complexities of library operations.

## Schema Overview

The database is composed of several interconnected tables handling users, books, loans, and administrative data.

### Core Tables

- **`ouvrage`**: Central table for all book metadata (ISBN, title, edition).
- **`exemplaire`**: Tracks individual physical copies of books and their current state (available, loaned, etc.).
- **`utilisateur`**: Extends the standard user concept with library-specific fields.
- **`emprunt`**: Records the history and current status of book loans.
- **`reservation`**: Manages the queue for unavailable items.

### Metadata Tables

- **`auteur`** & **`editeur`**: Store information about creators and publishers.
- **`categorie`**: Hierarchical classification for library items.
- **`type_utilisateur`**: Defines loan limits and penalty rates for different roles.

## Database Design Image

![Database Schema](database_design.png)
> Note: Replace this placeholder with the actual schema export image.

## Custom SQL Views

The system includes several optimized views for dashboarding and reporting:
- `v_exemplaires_disponibles`: Real-time availability of books.
- `v_emprunts_retard`: List of overdue loans with calculated penalties.
- `v_ouvrages_populaires`: Usage statistics for books.
- `v_dashboard_utilisateur`: Aggregated data for the user dashboard.

---
For development guidelines, see [Contributing](contributing.md).
