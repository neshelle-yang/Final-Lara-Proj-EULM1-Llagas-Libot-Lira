<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Ana Reyes', 'Ben Santos', 'Carla Dizon', 'Daniel Cruz', 'Ella Ramos',
            'Francis Uy', 'Grace Lim', 'Hannah Flores', 'Ivan Torres', 'Joy Mendoza'];

        foreach ($names as $i => $name) {
            Member::updateOrCreate(['student_no' => sprintf('2026-%04d', $i + 1)], [
                'fullname' => $name,
                'course' => 'BSIT',
                'year_level' => (string) ($i % 4 + 1),
                'status' => 'Active',
            ]);
        }
    }
}
