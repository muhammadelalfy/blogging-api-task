# Laravel Sanctum Installation Guide

## Step 1: Install Sanctum Package
```bash
composer require laravel/sanctum
```

## Step 2: Publish Sanctum Configuration
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

## Step 3: Run Sanctum Migrations
```bash
php artisan migrate
```

## Step 4: Add HasApiTokens Trait to User Model
The User model already has this trait added in `app/Models/User.php`:
```php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    // ...
}
```

## Step 5: Configure Sanctum Middleware (Laravel 11)
Add to `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->api(prepend: [
        Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ]);
})
```

## Step 6: Clear Caches
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

## Step 7: Test Sanctum Installation
```bash
php artisan tinker
```

Then run:
```php
$user = App\Models\User::factory()->create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password')
]);

$token = $user->createToken('test-token');
echo $token->plainTextToken;
```

## Step 8: Test API Authentication
Use the token from Step 7 to test authenticated endpoints:

```bash
curl -H "Authorization: Bearer {your-token}" \
     -H "Content-Type: application/json" \
     http://localhost:8000/api/user
```

## Expected Result
After installation, these endpoints should work:
- ✅ `GET /api/posts` (public)
- ✅ `GET /api/posts/{id}` (public)  
- ✅ `POST /api/posts` (requires token)
- ✅ `GET /api/user` (requires token)

## Troubleshooting

### If "Auth guard [sanctum] is not defined":
1. Make sure Sanctum is installed: `composer show laravel/sanctum`
2. Clear caches: `php artisan config:clear`
3. Check middleware is added to `bootstrap/app.php`

### If PostgreSQL driver issues persist:
```bash
php switch-to-sqlite.php
php artisan config:clear
php artisan migrate:fresh
```

Then continue with Sanctum installation.
