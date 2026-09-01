<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin default jika belum ada.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jamdigital.test'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
