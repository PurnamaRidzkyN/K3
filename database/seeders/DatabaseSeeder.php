<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder untuk tabel employees
        DB::table('employees')->insert([
            [
                'name' => 'Andi Pratama',
                'department' => 'IT Support',
                'email' => 'andi.pratama@company.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso',
                'department' => 'Network Engineering',
                'email' => 'budi.santoso@company.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Citra Dewi',
                'department' => 'Cyber Security',
                'email' => 'citra.dewi@company.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dimas Putra',
                'department' => 'Software Development',
                'email' => 'dimas.putra@company.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eka Lestari',
                'department' => 'Data Analytics',
                'email' => 'eka.lestari@company.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
