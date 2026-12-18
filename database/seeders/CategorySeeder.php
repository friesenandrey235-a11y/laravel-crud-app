<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed a few choices so the first post form has real related records to select.
        foreach (['Database Basics', 'Laravel Basics', 'PHP Fundamentals'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
