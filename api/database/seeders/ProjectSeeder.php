<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            ['name' => 'WorkTrack Web App',  'color' => '#1976D2', 'status' => 'active',    'description' => 'Main product development'],
            ['name' => 'Mobile App v2',       'color' => '#388E3C', 'status' => 'active',    'description' => 'iOS and Android rebuild'],
            ['name' => 'Client Portal',       'color' => '#F57C00', 'status' => 'paused',    'description' => 'External client dashboard'],
            ['name' => 'Legacy Migration',    'color' => '#7B1FA2', 'status' => 'completed', 'description' => 'Migrate old system data'],
        ];

        foreach ($projects as $project) {
            Project::create([
                ...$project,
                'organization_id' => 1,
            ]);
        }
    }
}
