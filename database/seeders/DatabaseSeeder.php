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
    User::create([
        'name' => 'HibaBajaou',
        'email' => 'hibabajaou@gmail.com',
        'password' => bcrypt('HiBa 123'),
        'role' => 'admin',
    ]);
}
}
