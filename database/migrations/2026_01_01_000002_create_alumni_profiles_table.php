<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //profil //daftar //akun
return new class extends Migration
{
    // buat tabel alumni_profiles yang terhubung 1-1 dengan users
    public function up(): void
    {
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('jurusan_id')->constrained('jurusans');
            $table->year('angkatan');
            $table->string('no_hp')->nullable();
            $table->string('kota')->nullable();
            $table->text('bio')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status_saat_ini', ['Bekerja', 'Wirausaha', 'Kuliah', 'Belum Bekerja'])->default('Belum Bekerja');
            $table->string('nama_instansi')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('catatan_verifikasi')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    // hapus tabel alumni_profiles
    public function down(): void
    {
        Schema::dropIfExists('alumni_profiles');
    }
};
