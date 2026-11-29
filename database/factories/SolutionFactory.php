<?php

namespace Database\Factories;

use App\Models\PageContent;
use Illuminate\Database\Eloquent\Factories\Factory;

class SolutionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true), 'slug' => fake()->unique()->slug(),
            'short_description' => fake()->sentence(), 'sort_order' => 0,
            'page_content_id' => PageContent::factory(),
        ];
    }
}
