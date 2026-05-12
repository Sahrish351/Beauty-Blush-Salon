<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'sahrish291103@gmail.com',
            'phone'    => '03069734142',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
    }
}