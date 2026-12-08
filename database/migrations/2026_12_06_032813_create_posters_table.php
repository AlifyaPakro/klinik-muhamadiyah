<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posters', function (Blueprint $table) {
            $table->uuid('id_poster')->primary();
            $table->foreignId('id')->constrained('users')->onDelete('cascade');
            $table->string('judul', 150);
            $table->text('deskripsi_singkat')->nullable();
            $table->string('file_gambar');
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posters');
    }
};