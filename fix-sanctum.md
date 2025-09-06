# Fix Laravel Sanctum Configuration

## Steps to Fix "Auth guard [sanctum] is not defined" Error

### 1. Clear Configuration Cache
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

### 2. Run New Migration (if using PostgreSQL)
```bash
php artisan migrate
```

### 3. If PostgreSQL Still Has Issues, Switch to SQLite Temporarily
```bash
php switch-to-sqlite.php
php artisan config:clear
php artisan migrate:fresh
```

### 4. Test Sanctum Configuration
```bash
php artisan tinker
```
Then run:
```php
use App\Models\User;
$user = User::factory()->create();
$token = $user->createToken('test-token');
echo $token->plainTextToken;
```

## What I've Fixed:

✅ **Added Sanctum guard to config/auth.php**
✅ **Created config/sanctum.php configuration**
✅ **Updated bootstrap/app.php with Sanctum middleware**
✅ **Added personal_access_tokens migration**

## API Testing After Fix:

1. **Create a user and get token:**
```bash
POST /api/register (if you have registration)
# OR create via tinker as shown above
```

2. **Test authenticated endpoint:**
```bash
GET /api/user
Headers: Authorization: Bearer {your-token}
```

3. **Test creating a post:**
```bash
POST /api/posts
Headers: 
  Authorization: Bearer {your-token}
  Content-Type: application/json
Body:
{
  "title": "Test Post",
  "content": "Test content",
  "category_id": 1,
  "status": "published"
}
```

## If Issues Persist:

1. Check that Laravel Sanctum package is installed:
   ```bash
   composer show laravel/sanctum
   ```

2. If not installed:
   ```bash
   composer require laravel/sanctum
   ```
