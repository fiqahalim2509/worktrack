<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::create([
            'name'               => 'WorkTrack Demo Co.',
            'slug'               => 'worktrack-demo',
            'timezone'           => 'Asia/Kuala_Lumpur',
            'work_hours_per_day' => 8.00,
        ]);
    }
}
