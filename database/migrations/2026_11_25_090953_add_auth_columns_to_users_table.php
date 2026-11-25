<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('id');
            $table->string('nama_lengkap')->nullable()->after('name');
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('admin')->after('email');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->after('role');
            $table->string('nomor_hp')->nullable()->after('status');
            $table->string('jabatan')->nullable()->after('nomor_hp');
            $table->string('instansi')->nullable()->after('jabatan');
            $table->text('alamat')->nullable()->after('instansi');
            $table->timestamp('last_login')->nullable()->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username', 'nama_lengkap', 'role', 'status',
                'nomor_hp', 'jabatan', 'instansi', 'alamat', 'last_login'
            ]);
        });
    }
};