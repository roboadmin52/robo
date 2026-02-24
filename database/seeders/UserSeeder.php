<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@robobotica.ae',
            'password' => Hash::make('password'),
            'phone' => '+971500000000',
            'gender' => 'Male',
            'nationality' => 'Emirati',
            'is_active' => true,
        ]);

        $admin->assignRole('Admin');

        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@robobotica.ae',
            'password' => Hash::make('password'),
            'phone' => '+971500000001',
            'gender' => 'Male',
            'nationality' => 'Indian',
            'is_active' => true,
        ]);

        $staff->assignRole('Staff');
    }
}
