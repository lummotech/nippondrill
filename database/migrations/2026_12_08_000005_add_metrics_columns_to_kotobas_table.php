<?php

use App\Models\Kotoba;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kotobas', function (Blueprint $table): void {
            $table->unsignedTinyInteger('mora_count')->default(0)->after('reading');
            $table->unsignedSmallInteger('example_len')->default(0)->after('example_jp');
        });

        // Fast SQL backfill for example_len first, and chunked mora_count backfill
        DB::statement("UPDATE kotobas SET example_len = CASE WHEN example_jp IS NOT NULL AND example_jp != '' AND example_id IS NOT NULL AND example_id != '' THEN CHAR_LENGTH(TRIM(BOTH '「」『』\"''' FROM REPLACE(example_jp, ' ', ''))) ELSE 0 END");

        // Fast SQL approximation for mora_count (reading length minus small glide kana & middle dots)
        DB::statement("
            UPDATE kotobas
            SET mora_count = LEAST(255, GREATEST(0,
                CHAR_LENGTH(reading)
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ゃ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ゅ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ょ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ぁ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ぃ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ぅ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ぇ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ぉ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ャ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ュ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ョ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ァ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ィ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ゥ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ェ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, 'ォ', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, '・', '')))
                - (CHAR_LENGTH(reading) - CHAR_LENGTH(REPLACE(reading, ' ', '')))
            ))
        ");

        Schema::table('kotobas', function (Blueprint $table): void {
            $table->index(['is_active', 'mora_count', 'id'], 'kotobas_active_mora_id_idx');
            $table->index(['is_active', 'category', 'mora_count', 'id'], 'kotobas_active_cat_mora_id_idx');
            $table->index(['is_active', 'example_len', 'id'], 'kotobas_active_exlen_id_idx');
            $table->index(['is_active', 'category', 'example_len', 'id'], 'kotobas_active_cat_exlen_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kotobas', function (Blueprint $table): void {
            $table->dropIndex('kotobas_active_mora_id_idx');
            $table->dropIndex('kotobas_active_cat_mora_id_idx');
            $table->dropIndex('kotobas_active_exlen_id_idx');
            $table->dropIndex('kotobas_active_cat_exlen_id_idx');
            $table->dropColumn(['mora_count', 'example_len']);
        });
    }
};
