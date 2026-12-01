<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //karier
return new class extends Migration
{
    // buat tabel riwayat karier dan pendidikan alumni
    public function up(): void
    {
        Schema::create('career_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_profile_id')->constrained('alumni_profiles')->cascadeOnDelete();
            $table->enum('jenis', ['Kerja', 'Kuliah', 'Wirausaha']);
            $table->string('instansi');
            $table->string('posisi');
            $table->year('tahun_mulai');
            $table->year('tahun_selesai')->nullable();
            $table->timestamps();
        });
    }

    // hapus tabel career_histories
    public function down(): void
    {
        Schema::dropIfExists('career_histories');
    }
};
