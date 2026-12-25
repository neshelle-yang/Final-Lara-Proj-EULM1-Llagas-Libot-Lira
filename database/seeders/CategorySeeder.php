<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Fiction', 'Non-Fiction', 'Science', 'Technology',
            'History', 'Biography', 'Mathematics', 'Reference',
        ] as $name) {
            Category::firstOrCreate(['category_name' => $name]);
        }
    }
}
