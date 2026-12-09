<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('basic_words', function (Blueprint $table) {
            $table->id();
            $table->string('word', 100);
            $table->string('romaji', 120);
            $table->string('meaning', 255);
            $table->enum('script', ['hiragana', 'katakana']);
            $table->enum('length_category', ['short', 'medium'])->default('short');
            $table->string('length_label', 40)->default('2 Suku Kata');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['word', 'script'], 'basic_words_word_script_unique');
            $table->index(['is_active', 'script', 'length_category'], 'basic_words_filter_idx');
            $table->index('romaji', 'basic_words_romaji_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('basic_words');
    }
};
