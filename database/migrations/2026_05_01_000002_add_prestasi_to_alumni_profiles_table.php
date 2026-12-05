<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//alumni berprestasi
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_profiles', function (Blueprint $table) {
            $table->boolean('is_berprestasi')->default(false)->after('verified_at');
            $table->string('prestasi')->nullable()->after('is_berprestasi');
        });
    }

    public function down(): void
    {
        Schema::table('alumni_profiles', function (Blueprint $table) {
            $table->dropColumn(['is_berprestasi', 'prestasi']);
        });
    }
};
