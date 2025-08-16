<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Let's create a sample user.
        User::create([
            'nis' => '123456789',
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'pass' => Hash::make('password'), // The password will be 'password'
            'alamat' => '123 Test Street, Sample City',
            'no_telp' => '081234567890',
            'foto' => 'default.jpg',
        ]);

        // You can add more users here if you want
        // User::create([...]);
    }
}