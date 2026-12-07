<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dinases', function (Blueprint $table) {
            $table->string('skm_tautan', 500)->nullable();   // tautan form SKM
            $table->string('skm_gambar')->nullable();        // gambar barcode yang diunggah admin (disk public)
        });
    }

    public function down(): void
    {
        Schema::table('dinases', function (Blueprint $table) {
            $table->dropColumn(['skm_tautan', 'skm_gambar']);
        });
    }
};