# Contributing to Moit Kurs

Thank you for considering contributing to Moit Kurs! This document provides guidelines and information for contributors.

## Table of Contents
- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [Development Setup](#development-setup)
- [Making Changes](#making-changes)
- [Submitting Changes](#submitting-changes)
- [Coding Standards](#coding-standards)
- [Testing](#testing)
- [Documentation](#documentation)

## Code of Conduct

By participating in this project, you agree to abide by our Code of Conduct. Please be respectful and constructive in all interactions.

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone https://github.com/yourusername/moitkurs.git`
3. Create a new branch: `git checkout -b feature/your-feature-name`

## Development Setup

### Prerequisites
- PHP 8.0.2 or higher
- Composer
- Node.js 16+ and npm
- MySQL 5.7+ or MariaDB
- Git

### Installation

1. **Install PHP dependencies:**
   ```bash
   composer install
   ```

2. **Install Node.js dependencies:**
   ```bash
   npm install
   ```

3. **Environment setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup:**
   - Create a MySQL database
   - Update `.env` with your database credentials
   - Run migrations: `php artisan migrate`
   - Seed database (optional): `php artisan db:seed`

5. **Build assets:**
   ```bash
   npm run dev
   ```

6. **Start development server:**
   ```bash
   php artisan serve
   ```

## Making Changes

### Branch Naming Convention
- `feature/description` - for new features
- `bugfix/description` - for bug fixes
- `hotfix/description` - for urgent fixes
- `docs/description` - for documentation updates

### Commit Message Format
```
type(scope): subject

body (optional)

footer (optional)
```

Types:
- `feat`: new feature
- `fix`: bug fix
- `docs`: documentation changes
- `style`: code style changes (formatting, etc.)
- `refactor`: code refactoring
- `test`: adding or updating tests
- `chore`: maintenance tasks

Example:
```
feat(auth): add password reset functionality

Implement password reset feature with email verification.
Includes new routes, controller methods, and email templates.

Closes #123
```

## Submitting Changes

1. **Ensure your code follows our standards:**
   ```bash
   ./vendor/bin/pint --test
   ```

2. **Run tests:**
   ```bash
   php artisan test
   ```

3. **Update documentation if needed**

4. **Push your changes:**
   ```bash
   git push origin feature/your-feature-name
   ```

5. **Create a Pull Request:**
   - Use our PR template
   - Provide clear description of changes
   - Link related issues
   - Add screenshots for UI changes

## Coding Standards

### PHP Standards
- Follow PSR-12 coding standard
- Use Laravel Pint for code formatting: `./vendor/bin/pint`
- Use meaningful variable and method names
- Add PHPDoc comments for classes and methods
- Follow Laravel naming conventions

### Frontend Standards
- Use consistent indentation (2 spaces)
- Follow existing CSS/JS patterns
- Optimize images and assets
- Ensure responsive design
- Test across different browsers

### Database Standards
- Use descriptive migration names
- Include rollback methods in migrations
- Use proper foreign key constraints
- Add indexes for frequently queried columns

## Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/CourseTest.php

# Run with coverage
php artisan test --coverage
```

### Writing Tests
- Write tests for new features
- Include both positive and negative test cases
- Use factories for test data
- Mock external services
- Follow AAA pattern (Arrange, Act, Assert)

### Test Types
- **Unit Tests**: Test individual methods/classes
- **Feature Tests**: Test complete user workflows
- **Browser Tests**: Test UI interactions (if applicable)

## Documentation

### Code Documentation
- Add PHPDoc comments for all public methods
- Document complex algorithms or business logic
- Update README.md for significant changes

### API Documentation
- Document all API endpoints
- Include request/response examples
- Specify required parameters and validation rules

### User Documentation
- Update user guides for new features
- Include screenshots for UI changes
- Provide clear step-by-step instructions

## Security

### Reporting Security Issues
Please report security vulnerabilities privately by emailing [security@moitkurs.uz]. Do not create public issues for security problems.

### Security Guidelines
- Never commit sensitive data (passwords, API keys, etc.)
- Use Laravel's built-in security features
- Validate and sanitize all user input
- Use HTTPS in production
- Follow OWASP security guidelines

## Performance

### Guidelines
- Optimize database queries (use eager loading)
- Implement caching where appropriate
- Optimize images and assets
- Use Laravel's performance best practices
- Profile code for bottlenecks

## Questions and Support

- **General Questions**: Create a GitHub Discussion
- **Bug Reports**: Use the bug report template
- **Feature Requests**: Use the feature request template
- **Security Issues**: Email security@moitkurs.uz

## Recognition

Contributors will be recognized in our README.md file. Thank you for helping make Moit Kurs better!

## License

By contributing to Moit Kurs, you agree that your contributions will be licensed under the same license as the project.