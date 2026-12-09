<?php

namespace Database\Seeders;

use App\Models\ModuleSetting;
use Illuminate\Database\Seeder;

class ModuleSettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $modules = [
            ['slug' => 'hiragana-katakana', 'name' => 'Hiragana & Katakana', 'group' => 'hafalan'],
            ['slug' => 'kanji', 'name' => 'Kanji', 'group' => 'hafalan'],
            ['slug' => 'kotoba', 'name' => 'Kotoba', 'group' => 'hafalan'],
            ['slug' => 'moji-goi', 'name' => 'Moji & Goi', 'group' => 'ujian'],
            ['slug' => 'bunpou', 'name' => 'Bunpou', 'group' => 'ujian'],
            ['slug' => 'dokkai', 'name' => 'Dokkai', 'group' => 'ujian'],
            ['slug' => 'choukai', 'name' => 'Choukai', 'group' => 'ujian'],
        ];

        foreach ($modules as $mod) {
            ModuleSetting::firstOrCreate(
                ['slug' => $mod['slug']],
                [
                    'name' => $mod['name'],
                    'group' => $mod['group'],
                    'status' => ModuleSetting::STATUS_ACTIVE,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
