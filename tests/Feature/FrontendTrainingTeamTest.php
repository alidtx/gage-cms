<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendTrainingTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_cards_use_only_the_training_pages_team(): void
    {
        PageContent::factory()->create([
            'page' => 'about', 'is_active' => true,
            'content' => ['team' => [['name' => 'Unrelated Leader']]],
        ]);
        $page = PageContent::factory()->create([
            'page' => 'gage_training_instruction', 'is_active' => true,
            'content' => ['team' => [
                ['name' => 'First Trainer', 'role' => 'Fire Instructor', 'image' => '/storage/trainer.jpg', 'bio' => "First paragraph.\n\nSecond paragraph."],
                ['name' => 'Second Trainer', 'bio' => '<script>alert(1)</script>', 'image' => 'javascript:alert(1)'],
            ]],
        ]);
        $this->get('/gage-training-instruction')
            ->assertSeeInOrder(['First Trainer', 'Fire Instructor', 'First paragraph.', 'Second paragraph.', 'Second Trainer'])
            ->assertSee('/storage/trainer.jpg')
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('javascript:alert(1)', false)
            ->assertDontSee('Unrelated Leader');

        $page->update(['content' => ['team' => []]]);
        $this->get('/gage-training-instruction')->assertOk()->assertDontSee('training-trainer-card');

        $page->update(['is_active' => false, 'content' => ['team' => [['name' => 'Hidden Trainer']]]]);
        $this->get('/gage-training-instruction')->assertOk()->assertDontSee('Hidden Trainer');
    }

    public function test_training_team_accepts_the_hyphenated_page_slug(): void
    {
        PageContent::factory()->create([
            'page' => 'gage-training-instruction', 'is_active' => true,
            'content' => ['team' => [['name' => 'Hyphenated Trainer']]],
        ]);
        $this->get('/gage-training-instruction')->assertSee('Hyphenated Trainer');
    }
}
