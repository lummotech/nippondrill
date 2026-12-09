<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kotobas', function (Blueprint $table): void {
            $table->id();
            $table->string('word', 60);
            $table->string('reading', 120);
            $table->string('romaji', 140);
            $table->string('meaning', 255);
            $table->string('category', 32);
            $table->string('example_jp', 300)->nullable();
            $table->string('example_id', 300)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['word', 'category'], 'kotobas_word_category_unique');
            $table->index(['is_active', 'category'], 'kotobas_active_category_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kotobas');
    }
};
