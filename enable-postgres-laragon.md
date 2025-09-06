# Enable PostgreSQL in Laragon

## Method 1: Enable PostgreSQL PHP Extension

1. **Open Laragon Menu**
   - Right-click on Laragon tray icon
   - Go to `PHP` → `Extensions`
   - Enable `pdo_pgsql` and `pgsql`
   - Restart Laragon

2. **Or Edit php.ini manually**
   - Open `C:\laragon\bin\php\php-8.x.x\php.ini`
   - Find and uncomment these lines:
     ```ini
     extension=pdo_pgsql
     extension=pgsql
     ```
   - Restart Apache/Nginx in Laragon

## Method 2: Use pgAdmin or Command Line

1. **Using Laragon's Terminal**
   - Open Laragon Terminal
   - Navigate to PostgreSQL bin folder:
     ```bash
     cd C:\laragon\bin\postgresql\postgresql-13.x\bin
     ```
   - Create database:
     ```bash
     createdb -U postgres blogging_api
     ```

## Method 3: Update .env File Manually

Edit your `.env` file and change these lines:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=blogging_api
DB_USERNAME=postgres
DB_PASSWORD=
```

## After Enabling PostgreSQL

Run these commands:
```bash
php artisan config:clear
php artisan migrate:fresh
```
