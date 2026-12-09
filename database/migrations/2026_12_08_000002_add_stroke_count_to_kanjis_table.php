<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kanjis', function (Blueprint $table): void {
            $table->unsignedTinyInteger('stroke_count')->nullable()->after('kunyomi');
            $table->index(['level', 'stroke_count'], 'kanjis_level_strokes_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kanjis', function (Blueprint $table): void {
            $table->dropIndex('kanjis_level_strokes_idx');
            $table->dropColumn('stroke_count');
        });
    }
};
