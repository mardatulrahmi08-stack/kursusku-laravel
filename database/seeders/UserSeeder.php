<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'email' => 'admin@kurusku.test',
                'nama_lengkap' => 'Administrator KurusKu',
                'role' => 'admin',
                'status' => 'Aktif',
                'nomor_hp' => '081234567890',
                'jabatan' => 'Administrator Sistem',
                'instansi' => 'KurusKu',
                'alamat' => 'Jl. Gurun Aua, Kubang Putiah, Kec. Banuhampu, Kota Bukittinggi, Sumatera Barat 26181',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'dosen1',
                'password' => Hash::make('dosen123'),
                'email' => 'dosen@kurusku.test',
                'nama_lengkap' => 'Budi Santoso, M.Kom',
                'role' => 'dosen',
                'status' => 'Aktif',
                'nomor_hp' => '081298765432',
                'jabatan' => 'Dosen Informatika',
                'instansi' => 'KurusKu',
                'alamat' => 'Jl. Pendidikan No. 1, Bukittinggi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}