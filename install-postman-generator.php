<?php

/**
 * Install Postman Generator Package
 * Since we can't use composer directly, we'll create instructions
 */

echo "To generate Postman collection, you need to install the package:\n\n";

echo "1. Install the package:\n";
echo "   composer require andreaselia/laravel-api-to-postman --dev\n\n";

echo "2. Publish the configuration:\n";
echo "   php artisan vendor:publish --provider=\"AndreasElia\\PostmanGenerator\\PostmanGeneratorServiceProvider\" --tag=\"postman-config\"\n\n";

echo "3. Generate Postman collection:\n";
echo "   php artisan export:postman\n\n";

echo "4. With bearer token (for authenticated routes):\n";
echo "   php artisan export:postman --bearer=\"your_api_token\"\n\n";

echo "The collection will be saved to storage/app/api-collection.json\n";
