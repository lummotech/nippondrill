<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanjis', function (Blueprint $table) {
            $table->id();
            $table->string('character', 10);
            $table->enum('level', ['N5', 'N4', 'N3', 'N2', 'N1']);
            $table->string('meaning', 255);
            $table->string('onyomi', 120)->nullable();
            $table->string('kunyomi', 120)->nullable();
            $table->string('example_word', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['character', 'level'], 'kanjis_character_level_unique');
            $table->index(['is_active', 'level'], 'kanjis_active_level_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanjis');
    }
};
