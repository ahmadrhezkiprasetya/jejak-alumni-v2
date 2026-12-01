<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //event
return new class extends Migration
{
    // buat tabel events untuk agenda reuni dan seminar alumni
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->dateTime('tanggal_mulai');
            $table->unsignedInteger('kuota')->nullable();
            $table->string('poster')->nullable();
            $table->timestamps();
        });
    }

    // hapus tabel events
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
