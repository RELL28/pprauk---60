<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'kemal',
            'email' => 'kemal@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa'
        ]);

        User::create([
            'name' => 'darel',
            'email' => 'darel@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

    }
}
