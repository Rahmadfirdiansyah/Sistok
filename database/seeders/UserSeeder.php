<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'superadmin@dasen.id',
            'password' => Hash::make('password123'),
            'role'     => 'superadmin',
        ]);

        User::create([
            'name'     => 'Admin Inventaris',
            'email'    => 'admin@dasen.id',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Staff Gudang',
            'email'    => 'staff@dasen.id',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);
    }
}
