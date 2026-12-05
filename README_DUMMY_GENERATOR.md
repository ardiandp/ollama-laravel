# Laravel Dual Database Dummy Data Generator

Generate dummy data for MySQL and MongoDB databases simultaneously using a single Artisan command.

## 1. Overview

This package provides a complete dummy data generation mechanism for Laravel 13 applications that use both MySQL (relational) and MongoDB (document-oriented) databases. It includes migrations, factories, seeders, services, and a custom Artisan command to populate both databases with realistic dummy data using Faker.

## 2. System Requirements

| Component | Requirement |
|-----------|-------------|
| PHP | 8.3+ |
| Laravel | 13.x |
| MySQL | 5.7+ or 8.x |
| MongoDB | 4.4+ |
| PHP Extension | ext-mongodb |
| Composer Package | mongodb/laravel-mongodb |

## 3. Installation

### Step 1: Install Dependencies

```bash
composer install
```

### Step 2: Install PHP MongoDB Extension

The PHP MongoDB extension (`ext-mongodb`) is required. If not installed:

**Windows (Laragon/XAMPP):**
1. Download the appropriate DLL from https://windows.php.net/downloads/pecl/releases/mongodb/
2. Place `php_mongodb.dll` in your PHP `ext` directory
3. Add `extension=mongodb` to your `php.ini`
4. Restart your web server / PHP

**Linux (Ubuntu/Debian):**
```bash
sudo apt-get install php-mongodb
sudo systemctl restart apache2  # or php-fpm
```

**macOS:**
```bash
brew install php@8.3
pecl install mongodb
# Add extension=mongodb to php.ini
```

Verify installation:
```bash
php -m | grep mongodb
```

### Step 3: Install Composer Package

```bash
composer require mongodb/laravel-mongodb
```

## 4. MySQL Configuration

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dummy_generator
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:
```bash
mysql -u root -e "CREATE DATABASE dummy_generator;"
```

## 5. MongoDB Configuration

Add MongoDB configuration to your `.env`:

```env
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DATABASE=dummy_generator
MONGODB_HOST=127.0.0.1
MONGODB_PORT=27017
```

The MongoDB connection is already configured in `config/database.php` as the `mongodb` connection.

## 6. Running the Dummy Generator

### Basic Usage

```bash
php artisan app:dummy-generate
```

This will:
- Initialize MongoDB collections and indexes
- Generate 10 departments and 1000 employees in MySQL
- Generate 5000 activity logs and 1000 notifications in MongoDB
- Display an execution report

### Custom Quantity

```bash
# Generate 5000 employees
php artisan app:dummy-generate --employees=5000

# Generate custom quantities for all collections
php artisan app:dummy-generate --employees=5000 --logs=10000 --notifications=2000
```

### Database Selection

```bash
# Generate data for both databases (default)
php artisan app:dummy-generate --database=all

# Generate data for MySQL only
php artisan app:dummy-generate --database=mysql

# Generate data for MongoDB only
php artisan app:dummy-generate --database=mongodb
```

### Run Migration

```bash
php artisan app:dummy-generate --migrate
```

### Reset Database (Controlled)

```bash
# Interactive reset with confirmation
php artisan app:dummy-generate --fresh

# Automated reset (no confirmation)
php artisan app:dummy-generate --fresh --force

# Combined: reset and generate custom data
php artisan app:dummy-generate --fresh --employees=1000 --logs=5000 --notifications=1000 --force
```

## 7. Command Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| `--employees` | Number of employees to generate | 1000 |
| `--logs` | Number of activity logs to generate | 5000 |
| `--notifications` | Number of notifications to generate | 1000 |
| `--database` | Database to target: all, mysql, mongodb | all |
| `--migrate` | Run MySQL migration before generating | false |
| `--fresh` | Reset database before generating | false |
| `--force` | Skip confirmation prompts | false |

## 8. Execution Report

After running the command, you'll see a report like:

```
========================================
   Dummy Data Generation Completed
========================================

MySQL:
  - Departments: 10
  - Employees: 1000

MongoDB:
  - Activity Logs: 5000
  - Notifications: 1000

Status:
  - MySQL: SUCCESS
  - MongoDB: SUCCESS

Execution Time: 2.34 seconds
```

## 9. Project Structure

```
app/
├── Console/
│   └── Commands/
│       └── DummyDataGenerateCommand.php
├── Services/
│   └── DummyData/
│       ├── MySQLGeneratorService.php
│       ├── MongoDBGeneratorService.php
│       ├── MongoDBInitializerService.php
│       └── DummyDataReportService.php
├── Models/
│   ├── Department.php
│   ├── Employee.php
│   ├── ActivityLog.php
│   └── Notification.php
database/
├── migrations/
│   ├── create_departments_table.php
│   └── create_employees_table.php
├── factories/
│   ├── DepartmentFactory.php
│   └── EmployeeFactory.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── MySQLSeeder.php
    └── MongoDBSeeder.php
```

## 10. Troubleshooting

### MongoDB Extension Not Loaded

```
PHP MongoDB extension is not loaded. Install ext-mongodb.
```

**Solution:** Install the PHP MongoDB extension as described in Section 3, Step 2.

### MongoDB Connection Failed

```
MongoDB connection failed: ...
```

**Solution:** Ensure MongoDB server is running and accessible at the configured URI.

### MySQL Connection Failed

```
MySQL connection failed: ...
```

**Solution:** Verify MySQL server is running and the database credentials in `.env` are correct.

### Invalid Database Parameter

```
Invalid database parameter: 'xxx'. Use: all, mysql, or mongodb.
```

**Solution:** Use one of the valid values: `all`, `mysql`, or `mongodb`.

### Invalid Quantity Parameter

If you pass `--employees=0` or negative values, the command will fail with exit code 1.

**Solution:** Use positive integers for all quantity parameters.

## 11. Testing

Run the test suite:

```bash
php artisan test
```

Or run specific tests:

```bash
php artisan test --filter=DummyDataGeneratorTest
```

Tests cover:
- MySQL and MongoDB connection validation
- Migration execution
- MongoDB collection and index creation
- MySQL data generation
- MongoDB data generation
- Employee-Department relationship
- Activity log and Notification references
- Data count validation
- Invalid parameter handling
- Database reset functionality

## 12. License

MIT License