<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//tabel //lowongan
return new class extends Migration
{
    // buat tabel info lowongan kerja dan beasiswa
    public function up(): void
    {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posted_by')->constrained('users');
            $table->string('judul');
            $table->string('perusahaan');
            $table->string('lokasi');
            $table->enum('tipe', ['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa']);
            $table->text('deskripsi');
            $table->string('link_lamaran')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    // hapus tabel job_posts
    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};
