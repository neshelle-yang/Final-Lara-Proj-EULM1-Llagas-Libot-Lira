<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Fiction', 'Information Technology', 'Science', 'History', 'Filipiniana'] as $name) {
            Category::firstOrCreate(['category_name' => $name]);
        }
    }
}
