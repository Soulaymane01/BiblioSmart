# Contributing to BiblioSmart

We welcome contributions to help improve BiblioSmart! Please follow these guidelines to ensure a smooth development process.

## Development Workflow

1. **Local Setup:** Follow the [Getting Started](getting-started.md) guide.
2. **Coding Standards:** We follow PSR-12 and standard Laravel conventions. Use **Laravel Pint** to format your code:
   ```bash
   ./vendor/bin/pint
   ```
3. **Branching:** Create a descriptive branch name for your features or fixes:
   ```bash
   git checkout -b feature/your-awesome-feature
   ```

## Testing

We use **Pest** for our testing suite. Ensure your changes don't break existing functionality:
```bash
php artisan test
```

## Pull Request Guidelines

- Ensure your code is well-commented where necessary.
- Update the documentation in `/docs` if you add new features.
- Write tests for new functionality.
- Provide a clear description of the changes in your PR.

## Tooling
- **Composer:** For PHP dependency management.
- **NPM:** For frontend asset management.
- **Git:** For version control.

---
Thank you for contributing to BiblioSmart!
