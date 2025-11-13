<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user with properly hashed password
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@dok3.com',
            'password' => 'password123', // Will be automatically hashed due to User model cast
            'email_verified_at' => now(),
        ]);

        // Create additional test users
        User::factory(5)->create();

        // Create test products
        Product::factory(10)->create();
    }
}
