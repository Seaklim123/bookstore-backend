php artisan migrate
php artisan db:seed

php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=UserSeeder
# create controller
php artisan make:controller Api/Admin/PermissionController
php artisan make:controller ProductController --resource
php artisan migrate
php artisan db:seed --class=PermissionSeeder

# store image
php artisan storage:link

# clear 
php artisan config:clear
php artisan cache:clear
php artisan route:clear
composer dump-autoload
php artisan optimize:clear
php artisan route:list
