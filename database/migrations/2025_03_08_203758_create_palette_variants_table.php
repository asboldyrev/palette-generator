<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('palette_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generated_palette_id')->constrained()->onDelete('cascade');
            $table->string('algorithm_name');
            $table->json('palette_data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('palette_variants');
    }
};
