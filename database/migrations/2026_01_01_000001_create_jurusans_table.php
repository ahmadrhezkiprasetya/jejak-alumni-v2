<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //jurusan
return new class extends Migration
{
    // buat tabel master jurusans
    public function up(): void
    {
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->timestamps();
        });
    }

    // hapus tabel jurusans
    public function down(): void
    {
        Schema::dropIfExists('jurusans');
    }
};
