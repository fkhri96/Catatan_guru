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
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Fairuz',
            'email'     => 'fairuz@gmail.com',
            'role'      => 'Murid',
            'password'  => Hash::make('123123123'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Yanto',
            'email'     => 'yanto@gmail.com',
            'role'      => 'Murid',
            'password'  => Hash::make('123123123'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'budi',
            'email'     => 'budi@gmail.com',
            'role'      => 'Murid',
            'password'  => Hash::make('123123123'),
            'is_tugas'  => false,
        ]);
    }
}
