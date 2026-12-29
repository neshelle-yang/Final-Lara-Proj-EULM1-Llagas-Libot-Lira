<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@library.test'],
            [
                'name' => 'Library Admin',
                'password' => Hash::make('Password123!'),
                'role' => 'Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@library.test'],
            [
                'name' => 'Library Staff',
                'password' => Hash::make('Password123!'),
                'role' => 'Staff',
            ]
        );

        $this->call([CategorySeeder::class, BookSeeder::class, MemberSeeder::class, BorrowingSeeder::class]);
    }
}
