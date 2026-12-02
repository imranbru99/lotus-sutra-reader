<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\LotusNote::query()->updateOrCreate(
            ['chapter_name' => 'Chapter 1'],
            [
                'chapter_name' => 'Chapter 1',
                'translation' => 'Translation 1',
                'read_on' => '2026-12-02',
                'discuss_line' => 'Line to discuss 1',
                'group_name' => 'Group 1',
                'discussed' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\LotusNote::query()->updateOrCreate(
            ['chapter_name' => 'Chapter 2'],
            [
                'chapter_name' => 'Chapter 2',
                'translation' => 'Translation 2',
                'read_on' => '2026-12-03',
                'discuss_line' => 'Line to discuss 2',
                'group_name' => 'Group 2',
                'discussed' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\LotusNote::query()->updateOrCreate(
            ['chapter_name' => 'Chapter 3'],
            [
                'chapter_name' => 'Chapter 3',
                'translation' => 'Translation 3',
                'read_on' => '2026-12-04',
                'discuss_line' => 'Line to discuss 3',
                'group_name' => 'Group 3',
                'discussed' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Lotuspage Center',
                'reach' => 'desk1@lotus-sutra-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Lotuspage Center',
                'reach' => 'desk2@lotus-sutra-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Lotuspage Center',
                'reach' => 'desk3@lotus-sutra-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
