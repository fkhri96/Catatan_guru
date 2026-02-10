<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama'      => 'Fakhri', // Ganti '' dengan 'nama'
            'email'     => 'admin@gmail.com',
            'role'      => 'Admin',
            'password'  => Hash::make('123123123'),
        ]);

        User::create([
            'nama'      => 'marianto',
            'email'     => 'marianto@gmail.com',
            'role'      => 'Guru',
            'password'  => Hash::make('123123123'),
        ]);

        User::create([
            'nama'      => 'oktavia',
            'email'     => 'oktavia@gmail.com',
            'role'      => 'Guru',
            'password'  => Hash::make('123123123'),
        ]);

        User::create([
            'nama'      => 'burhan',
            'email'     => 'burhan@gmail.com',
            'role'      => 'Guru',
            'password'  => Hash::make('123123123')
        ]);
    }
}
