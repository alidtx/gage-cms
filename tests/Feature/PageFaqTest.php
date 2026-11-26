<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageFaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_pages_show_only_their_own_faqs_in_saved_order(): void
    {
        $slugs = ['gage-security-detail', 'gage-fire-safety-detail', 'gage-technology-detail'];
        foreach ($slugs as $index => $slug) {
            PageContent::factory()->create([
                'page' => $index === 1 ? str_replace('-', '_', $slug) : $slug,
                'is_active' => true,
                'content' => ['faqs' => [
                    ['question' => 'First '.$slug, 'answer' => 'Answer '.$slug],
                    ['question' => 'Second '.$slug, 'answer' => '<script>alert(1)</script>'],
                    ['question' => 'Incomplete question', 'answer' => ' '],
                ]],
            ]);
        }
        foreach ($slugs as $slug) {
            $response = $this->getDefaultServiceDetail($slug)->assertOk()
                ->assertSeeInOrder(['First '.$slug, 'Second '.$slug])
                ->assertSee('Answer '.$slug)->assertSee('<script>alert(1)</script>')
                ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Incomplete question');
            foreach (array_diff($slugs, [$slug]) as $other) {
                $response->assertDontSee('First '.$other);
            }
        }
    }

    public function test_missing_empty_and_inactive_faqs_hide_the_section(): void
    {
        foreach (['gage-security-detail', 'gage-fire-safety-detail', 'gage-technology-detail'] as $slug) {
            $this->getDefaultServiceDetail($slug)->assertOk()->assertDontSee('data-page-faq', false);
            $page = PageContent::factory()->create(['page' => $slug, 'is_active' => true, 'content' => ['faqs' => []]]);
            $this->getDefaultServiceDetail($slug)->assertOk()->assertDontSee('data-page-faq', false);
            $page->update(['is_active' => false, 'content' => ['faqs' => [['question' => 'Hidden question', 'answer' => 'Hidden answer']]]]);
            $this->getDefaultServiceDetail($slug)->assertOk()->assertDontSee('data-page-faq', false)->assertDontSee('Hidden question');
        }
    }
}
