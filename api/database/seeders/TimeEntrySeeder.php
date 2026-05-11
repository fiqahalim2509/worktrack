<?php

namespace Database\Seeders;

use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimeEntrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entries = [
            ['user_id' => 2, 'project_id' => 1, 'started_at' => Carbon::today()->setTime(9, 0),  'ended_at' => Carbon::today()->setTime(12, 0), 'notes' => 'Built dashboard components'],
            ['user_id' => 2, 'project_id' => 1, 'started_at' => Carbon::today()->setTime(13, 0), 'ended_at' => Carbon::today()->setTime(17, 0), 'notes' => 'Vue router setup'],
            ['user_id' => 3, 'project_id' => 2, 'started_at' => Carbon::today()->setTime(9, 0),  'ended_at' => Carbon::today()->setTime(11, 30), 'notes' => 'API endpoints for auth'],
            ['user_id' => 4, 'project_id' => 1, 'started_at' => Carbon::today()->setTime(10, 0), 'ended_at' => Carbon::today()->setTime(15, 0), 'notes' => 'Figma handoff review'],
        ];

        foreach ($entries as $entry) {
            TimeEntry::create([...$entry, 'is_manual' => false]);
        }
    }
}
