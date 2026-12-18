<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@pojok-cafe.com'],
            [
                'name' => 'Owner',
                'phone' => '081234567890',
                'role' => 'owner',
                'password' => Hash::make('owner123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cashier@pojok-cafe.com'],
            [
                'name' => 'Cashier',
                'phone' => '089876543210',
                'role' => 'cashier',
                'password' => Hash::make('cashier123'),
            ]
        );
        
        $this->command->info('Akun Owner dan Cashier berhasil dibuat dengan password yang di-hash!');
    }
}