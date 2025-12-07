<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Supervisor
        DB::table('users')->insert([
            'name' => 'Budi Supervisor',
            'email' => 'spv@trisakti.com',
            'password' => Hash::make('password123'), // Password aman
            'role' => 'supervisor',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Akun Staff Payroll
        DB::table('users')->insert([
            'name' => 'Ani Staff',
            'email' => 'staff@trisakti.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}