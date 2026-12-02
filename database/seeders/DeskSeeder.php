<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\QuoteCard::query()->updateOrCreate(
            ['quote_line' => 'Line 1'],
            [
                'quote_line' => 'Line 1',
                'source_name' => 'Source 1',
                'shown_on' => '2026-12-02',
                'verified' => true,
                'tradition' => 'theravada',
                'share' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\QuoteCard::query()->updateOrCreate(
            ['quote_line' => 'Line 2'],
            [
                'quote_line' => 'Line 2',
                'source_name' => 'Source 2',
                'shown_on' => '2026-12-03',
                'verified' => false,
                'tradition' => 'mahayana',
                'share' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\QuoteCard::query()->updateOrCreate(
            ['quote_line' => 'Line 3'],
            [
                'quote_line' => 'Line 3',
                'source_name' => 'Source 3',
                'shown_on' => '2026-12-04',
                'verified' => true,
                'tradition' => 'modern',
                'share' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Wisdomline Center',
                'reach' => 'desk1@wisdom-quotes-daily.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Wisdomline Center',
                'reach' => 'desk2@wisdom-quotes-daily.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Wisdomline Center',
                'reach' => 'desk3@wisdom-quotes-daily.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
