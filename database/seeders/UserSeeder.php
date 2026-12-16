<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun awal untuk pengujian lokal.
     * Kata sandi semua akun: password
     * Ganti kata sandi ini sebelum sistem dipakai sungguhan.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@ikatanjung.test', 'role' => 'admin'],
            ['name' => 'Kasir', 'email' => 'kasir@ikatanjung.test', 'role' => 'kasir'],
            ['name' => 'Pemilik Toko', 'email' => 'pemilik@ikatanjung.test', 'role' => 'pemilik'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                    'is_active' => true,
                ],
            );
        }
    }
}
