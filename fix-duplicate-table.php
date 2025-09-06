<?php

/**
 * Fix duplicate table issue
 */

echo "=== Fixing Duplicate Table Issue ===\n\n";

echo "The personal_access_tokens table already exists in your database.\n";
echo "This happened when we ran 'php artisan install:api' earlier.\n\n";

echo "To fix this issue, run these commands:\n\n";

echo "1. Check migration status:\n";
echo "   php artisan migrate:status\n\n";

echo "2. If the migration is pending, mark it as run:\n";
echo "   php artisan migrate --pretend\n\n";

echo "3. Clear configuration cache:\n";
echo "   php artisan config:clear\n";
echo "   php artisan route:clear\n";
echo "   php artisan cache:clear\n\n";

echo "4. Test Sanctum is working:\n";
echo "   php artisan tinker\n";
echo "   Then run: \$user = App\\Models\\User::factory()->create();\n";
echo "   Then run: \$token = \$user->createToken('test');\n";
echo "   Then run: echo \$token->plainTextToken;\n\n";

echo "The Sanctum configuration should now work correctly!\n";
echo "The 'Auth guard [sanctum] is not defined' error should be resolved.\n";
