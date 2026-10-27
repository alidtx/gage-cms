<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_page_shows_only_latest_published_category_articles(): void
    {
        $category = NewsCategory::factory()->create(['slug' => 'program_and_training', 'is_active' => true]);
        foreach (range(1, 4) as $number) {
            News::factory()->create(['news_category_id' => $category->id, 'title' => 'Training update '.$number, 'status' => 'published', 'published_at' => now()->subDays($number)]);
        }
        News::factory()->create(['news_category_id' => $category->id, 'title' => 'Hidden draft', 'status' => 'draft', 'published_at' => now()->subDay()]);
        News::factory()->create(['news_category_id' => $category->id, 'title' => 'Future update', 'status' => 'published', 'published_at' => now()->addDays(2)]);
        $other = NewsCategory::factory()->create(['is_active' => true]);
        News::factory()->create(['news_category_id' => $other->id, 'title' => 'Other category update', 'status' => 'published', 'published_at' => now()->subDay()]);
        $this->get('/gage-training-instruction')->assertOk()->assertSeeInOrder(['Training update 1', 'Training update 2', 'Training update 3'])
            ->assertDontSee('Training update 4')->assertDontSee('Hidden draft')->assertDontSee('Future update')
            ->assertDontSee('Other category update')->assertDontSee('Training that comes to you.')
            ->assertSee('category=program_and_training');
    }
}
