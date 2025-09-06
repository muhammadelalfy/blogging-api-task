# PostgreSQL Setup Guide

## 1. Update .env file

Replace the database configuration in your `.env` file with:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=blogging_api
DB_USERNAME=postgres
DB_PASSWORD=your_postgres_password
```

## 2. Create PostgreSQL Database

Connect to PostgreSQL and create the database:

```sql
CREATE DATABASE blogging_api;
CREATE USER blogging_user WITH ENCRYPTED PASSWORD 'your_secure_password';
GRANT ALL PRIVILEGES ON DATABASE blogging_api TO blogging_user;
```

Or use the default postgres user by just creating the database:

```sql
CREATE DATABASE blogging_api;
```

## 3. Install PostgreSQL PHP Extension

Make sure you have the PostgreSQL PHP extension installed:

- On Windows with Laragon: Usually already included
- On Ubuntu: `sudo apt-get install php-pgsql`
- On macOS: `brew install php-pgsql`

## 4. Run Migrations

After updating the .env file:

```bash
php artisan migrate:fresh
```

## 5. Verify Connection

Test the database connection:

```bash
php artisan tinker
DB::connection()->getPdo();
```
