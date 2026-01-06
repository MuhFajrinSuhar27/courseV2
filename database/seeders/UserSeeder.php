<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        //student
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'fajrin@gmail.com',
            'password' => 'fajrin123',
        ]);
        
        //teacher
        User::factory()->create([
            'name'  => 'Test User2',
            'email' => 'teacher@gmail.com',
            'role'  => 'teacher',
            'password' => 'fajrin123',
        ]);
    }
}
