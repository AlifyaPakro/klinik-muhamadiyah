<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('page_name');
            $table->unsignedBigInteger('views')->default(0);
            $table->date('date');
            $table->timestamps();
            $table->unique(['page_name', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_metrics');
    }
};