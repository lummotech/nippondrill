<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kotobas', function (Blueprint $table): void {
            $table->index(['is_active', 'category', 'id'], 'kotobas_active_cat_id_idx');
            $table->index(['is_active', 'id'], 'kotobas_active_id_idx');
            $table->index('word', 'kotobas_word_idx');
            $table->index('romaji', 'kotobas_romaji_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kotobas', function (Blueprint $table): void {
            $table->dropIndex('kotobas_active_cat_id_idx');
            $table->dropIndex('kotobas_active_id_idx');
            $table->dropIndex('kotobas_word_idx');
            $table->dropIndex('kotobas_romaji_idx');
        });
    }
};
