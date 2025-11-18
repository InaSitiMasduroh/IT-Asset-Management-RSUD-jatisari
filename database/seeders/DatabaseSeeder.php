<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // buat akun admin manual jika belum ada
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]);
        }

        // buat akun staff contoh jika belum ada
        if (!User::where('email', 'staff@example.com')->exists()) {
            User::create([
                'name' => 'Staff',
                'email' => 'staff@example.com',
                'password' => bcrypt('password123'),
                'role' => 'staff',
            ]);
        }

        // panggil CategorySeeder juga
        $this->call(CategorySeeder::class);
    }
}
