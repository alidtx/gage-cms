<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UrlRedirectFactory extends Factory
{
    public function definition(): array
    {
        return ['source_path' => '/old-'.fake()->unique()->slug(), 'destination' => '/about', 'status_code' => 301, 'is_active' => true];
    }
}
