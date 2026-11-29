<?php

namespace Database\Seeders;

use App\Models\Solution;
use App\Services\SolutionContent;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            'Guards, fire systems, staff training and connectivity for island properties.',
            'Discreet, high-assurance security, cash in transit and fire protection.',
            'Fire protection and security for power houses, fuel farms and warehouses.',
            'Fire systems, alarms and access control for high-rise and mixed-use buildings.',
            'Safety systems and training for airports, schools and healthcare facilities.',
        ];
        $position = 0;
        foreach ([
            'resorts-hotels' => 'Resorts & Hotels',
            'banks-diplomatic-missions' => 'Banks & Diplomatic Missions',
            'industrial-fuel-utilities' => 'Industrial, Fuel & Utilities',
            'residential-mixed-use' => 'Residential & Mixed-use',
            'public-facilities' => 'Public Facilities',
        ] as $slug => $title) {
            $description = $descriptions[$position++];
            if (Solution::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }
            $solution = Solution::create([
                'title' => $title, 'slug' => $slug, 'sort_order' => Solution::max('sort_order') + 1,
                'short_description' => $description,
            ]);
            $page = app(SolutionContent::class)->createPage($solution);
            $page->update(['is_active' => true]);
        }
    }
}
