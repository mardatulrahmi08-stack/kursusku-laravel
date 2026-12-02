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
            'username'     => 'admin',
            'password'     => Hash::make('password'),
            'email'        => 'admin@kursusku.test',
            'nama_lengkap' => 'Administrator KursusKu',
            'role'         => 'admin',
            'status'       => 'Aktif',
        ]);
    }
}