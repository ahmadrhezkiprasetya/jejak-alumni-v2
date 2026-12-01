<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //verifikasi
return new class extends Migration
{
    // buat tabel log riwayat verifikasi admin
    public function up(): void
    {
        Schema::create('verification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users');
            $table->enum('aksi', ['verified', 'rejected']);
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    // hapus tabel verification_logs
    public function down(): void
    {
        Schema::dropIfExists('verification_logs');
    }
};
