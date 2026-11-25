<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('email')->unique();
            $table->string('nama_lengkap');
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('admin');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->string('nomor_hp')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('instansi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('remember_token', 255)->nullable();
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};