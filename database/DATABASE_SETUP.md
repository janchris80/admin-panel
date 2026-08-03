# Database Setup Guide

## Switching from SQLite to MySQL/PostgreSQL

### 1. Environment Configuration

Create or update your `.env` file with the following settings:

```env
APP_NAME=Admin Panel
APP_ENV=development
APP_DEBUG=true

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_panel
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

### 2. Database Setup

#### MySQL Setup:
```sql
-- Create database
CREATE DATABASE admin_panel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (optional)
CREATE USER 'admin_panel'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON admin_panel.* TO 'admin_panel'@'localhost';
FLUSH PRIVILEGES;
```

#### PostgreSQL Setup:
```sql
-- Create database
CREATE DATABASE admin_panel;

-- Create user (optional)
CREATE USER admin_panel WITH PASSWORD 'your_password';
GRANT ALL PRIVILEGES ON DATABASE admin_panel TO admin_panel;
```

### 3. Update .env for PostgreSQL:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=admin_panel
DB_USERNAME=postgres
DB_PASSWORD=your_password
DB_CHARSET=utf8
DB_COLLATION=utf8_unicode_ci
```

### 4. Run Migrations

After setting up your database, run the migrations:

```bash
php database/migrate.php
```

### 5. Seed the Database

Run the seeders to populate initial data:

```bash
php database/seed.php
php database/rbac_seeder.php
```

## Features

- **Multi-Database Support**: MySQL, PostgreSQL, and SQLite
- **Environment-Based Configuration**: Different settings per environment
- **Automatic Connection Handling**: Switches between database types automatically
- **Migration Compatibility**: Works with both SQLite and MySQL/PostgreSQL syntax

## Notes

- SQLite is only allowed for `local` and `staging` environments
- For `development` and `production`, use MySQL or PostgreSQL
- The system automatically detects the connection type and adjusts SQL syntax
- All existing migrations will work with the new database setup
