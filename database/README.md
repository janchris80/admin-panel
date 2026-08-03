# Database Setup

This directory contains the database configuration and migrations for the Admin Panel.

## Files

- `migrations/` - Database migration files
- `migrate.php` - Migration runner script
- `seed.php` - Database seeder script

## Setup Steps

1. **Update your `.env` file** to include:
   ```
   DB_PATH=database/app.sqlite
   ```

2. **Run migrations** to create tables:
   ```bash
   php database/migrate.php
   ```

3. **Seed the database** with default data:
   ```bash
   php database/seed.php
   ```

## Default Login

After seeding, you can login with:
- Email: `admin@example.com`
- Password: `password`

## Database Location

The SQLite database file will be created at: `database/app.sqlite`
