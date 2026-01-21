<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan tabel roles terisi dulu
        DB::table('roles')->insertOrIgnore([
            ['id' => 1, 'name' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'User', 'created_at' => now(), 'updated_at' => now()],
        ]);


        // Buat 5 user acak
        User::factory(5)->create();

        // Buat user spesifik
        User::create([
            'role_id' => 1, // pastikan role_id ini ada di tabel roles
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
        ]);

        $this->call([
            KasusSeeder::class,
            PendampinganSeeder::class,
        ]);
    }
}
