<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MissionTrip::query()->updateOrCreate(
            ['team_name' => 'Team 1'],
            [
                'team_name' => 'Team 1',
                'city_sent' => 'City 1',
                'departs_on' => '2026-12-02',
                'funds_open' => 18.50,
                'team_size' => 3,
                'cleared' => true,
                'briefing' => 'Notes for briefing on record 1.'
            ]
        );
        \App\Models\MissionTrip::query()->updateOrCreate(
            ['team_name' => 'Team 2'],
            [
                'team_name' => 'Team 2',
                'city_sent' => 'City 2',
                'departs_on' => '2026-12-03',
                'funds_open' => 36.50,
                'team_size' => 7,
                'cleared' => false,
                'briefing' => 'Notes for briefing on record 2.'
            ]
        );
        \App\Models\MissionTrip::query()->updateOrCreate(
            ['team_name' => 'Team 3'],
            [
                'team_name' => 'Team 3',
                'city_sent' => 'City 3',
                'departs_on' => '2026-12-04',
                'funds_open' => 54.50,
                'team_size' => 11,
                'cleared' => true,
                'briefing' => 'Notes for briefing on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sendmap Ministry',
                'reach' => 'desk1@mission-trip-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Sendmap Ministry',
                'reach' => 'desk2@mission-trip-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Sendmap Ministry',
                'reach' => 'desk3@mission-trip-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
