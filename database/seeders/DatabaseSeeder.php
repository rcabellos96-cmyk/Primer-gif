<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rodrigo@gmail.com'],
            [
                'name' => 'Administrador Rodrigo',
                'password' => bcrypt('2026Admin#'),
                'is_admin' => true,
            ]
        );
    }
}
