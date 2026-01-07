<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only call PermissionSeeder if permissions don't exist
        if (\Spatie\Permission\Models\Permission::count() === 0) {
            $this->call(PermissionSeeder::class);
        }

        // Create Admin User (only if doesn't exist)
        $admin = User::firstOrCreate(
            ['email' => 'admin@bookstore.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
        
        // Assign Admin role from Spatie
        if (!$admin->hasRole('Admin')) {
            $admin->assignRole('Admin');
        }

        // Create Customer User (only if doesn't exist)
        $customer = User::firstOrCreate(
            ['email' => 'customer@bookstore.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // Create Categories (only if they don't exist)
        if (Category::count() === 0) {
            $categories = [
                ['name' => 'Fiction', 'description' => 'Fictional stories', 'slug' => 'fiction'],
                ['name' => 'Non-Fiction', 'description' => 'Real stories', 'slug' => 'non-fiction'],
                ['name' => 'Technology', 'description' => 'Tech books', 'slug' => 'technology'],
            ];

            foreach ($categories as $category) {
                Category::create($category);
            }
        }

        // Create Sample Books (only if they don't exist)
        if (Book::count() === 0) {
            Book::create([
                'category_id' => 1,
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'description' => 'A classic American novel',
                'price' => 12.99,
                'stock' => 50,
                'pages' => 180,
                'publisher' => 'Scribner',
                'language' => 'English',
            ]);

            Book::create([
                'category_id' => 3,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'description' => 'A Handbook of Agile Software Craftsmanship',
                'price' => 39.99,
                'stock' => 30,
                'pages' => 464,
                'publisher' => 'Prentice Hall',
                'language' => 'English',
            ]);
        }

        
    }
}