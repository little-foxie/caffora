<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder {
    public function run()
    {
        DB::table('users')->insert([
            'username' => 'admin',
            'name' => 'Admin Caffora',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // password awal
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
