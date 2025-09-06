# Laravel Sanctum Built-in Authentication Guide

## Using Sanctum's Built-in Features

Laravel Sanctum provides built-in token authentication without requiring custom login/register routes.

## How to Create Tokens (Multiple Methods)

### Method 1: Using Tinker (Development/Testing)
```bash
php artisan tinker
```

```php
// Create a user
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123')
]);

// Create a token
$token = $user->createToken('api-token');
echo $token->plainTextToken;
```

### Method 2: Using Database Seeder
Create `database/seeders/UserSeeder.php`:
```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => bcrypt('password123'),
        ]);

        $token = $user->createToken('api-token');
        
        $this->command->info('API Token: ' . $token->plainTextToken);
    }
}
```

Run: `php artisan db:seed --class=UserSeeder`

### Method 3: Custom Registration Route (Optional)
If you need a registration endpoint, add to `routes/api.php`:

```php
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $token = $user->createToken('api-token');

    return response()->json([
        'user' => $user,
        'token' => $token->plainTextToken,
    ]);
});
```

## Current API Endpoints

### Public Endpoints (No Token Required)
```
GET  /api/posts              - List all posts
GET  /api/posts/{id}         - Show single post
GET  /api/categories         - List all categories  
GET  /api/categories/{id}    - Show single category
GET  /api/categories/{id}/posts - List posts by category
```

### Protected Endpoints (Token Required)
```
GET  /api/user               - Get authenticated user

POST /api/posts              - Create post
PUT  /api/posts/{id}         - Update post
DELETE /api/posts/{id}       - Delete post

GET  /api/posts/{id}/comments - List post comments
POST /api/comments           - Create comment
PUT  /api/comments/{id}      - Update comment
DELETE /api/comments/{id}    - Delete comment

POST /api/categories         - Create category
PUT  /api/categories/{id}    - Update category
DELETE /api/categories/{id}  - Delete category
```

## Token Usage in Headers
```
Authorization: Bearer {your-token-here}
```

## Testing with cURL
```bash
# Get user info
curl -H "Authorization: Bearer 1|your-token-here" \
     http://localhost:8000/api/user

# Create a post
curl -X POST \
     -H "Authorization: Bearer 1|your-token-here" \
     -H "Content-Type: application/json" \
     -d '{"title":"Test Post","content":"Content","category_id":1,"status":"published"}' \
     http://localhost:8000/api/posts
```

## Token Management

### Revoke Token (in your app logic)
```php
$user->tokens()->delete(); // Revoke all tokens
$user->currentAccessToken()->delete(); // Revoke current token
```

### Token Abilities (Optional)
```php
$token = $user->createToken('api-token', ['posts:create', 'posts:read']);
```

## Benefits of Built-in Approach

✅ **Simpler** - No custom auth controllers needed
✅ **Secure** - Uses Laravel's built-in authentication
✅ **Flexible** - Create tokens programmatically
✅ **Stateless** - Perfect for API authentication
✅ **Scalable** - Built-in token management
