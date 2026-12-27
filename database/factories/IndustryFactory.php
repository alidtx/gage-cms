<?php

namespace Database\Factories;

use App\Models\PageContent;
use Illuminate\Database\Eloquent\Factories\Factory;

class IndustryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true), 'slug' => fake()->unique()->slug(),
            'page_content_id' => PageContent::factory(),
        ];
    }
}
