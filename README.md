php artisan migrate
php artisan db:seed
# create controller
php artisan make:controller Api/Admin/PermissionController
php artisan make:controller ProductController --resource
php artisan migrate
php artisan db:seed --class=PermissionSeeder

# clear 
php artisan config:clear
php artisan cache:clear
php artisan route:clear
composer dump-autoload
php artisan optimize:clear
php artisan route:list
