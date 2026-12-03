<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash (bcrypt) oleh cast 'hashed' di model User.
        User::updateOrCreate(
            ['email' => 'admin@kursusku.test'],
            [
                'name'        => 'Administrator KursusKu',
                'username'    => 'admin',
                'password'    => 'Admin@12345',
                'role'        => 'admin',
                'phone'       => '081234567890',
                'institution' => 'KursusKu UIN',
                'status'      => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@kursusku.test'],
            [
                'name'        => 'Operator KursusKu',
                'username'    => 'operator',
                'password'    => 'Operator@12345',
                'role'        => 'operator',
                'phone'       => '081298765432',
                'institution' => 'KursusKu UIN',
                'status'      => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'teja@kursusku.test'],
            [
                'name'        => 'Teja Lesmana Zuhri',
                'username'    => 'teja',
                'password'    => 'Teja@12345',
                'role'        => 'user',
                'phone'       => '082112345678',
                'institution' => 'UIN Syech M. Djamil Djambek Bukittinggi',
                'status'      => 'active',
            ]
        );
    }
}
