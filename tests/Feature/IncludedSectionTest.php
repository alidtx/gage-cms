<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncludedSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_detail_page_displays_its_own_section_and_uploaded_image(): void
    {
        $slugs = ['gage-security-detail', 'gage-fire-safety-detail', 'gage-technology-detail'];
        foreach ($slugs as $index => $slug) {
            PageContent::factory()->create(['page' => $index === 1 ? str_replace('-', '_', $slug) : $slug,
                'is_active' => true, 'content' => ['sections' => [[
                    'key' => 'whats_included', 'type' => 'text_image', 'title' => 'Included '.$slug,
                    'subtitle' => "First paragraph\n\nSecond paragraph",
                    'image' => '/storage/'.$slug.'.jpg', 'image_alt' => 'Photo '.$slug,
                    'items' => [['title' => 'First checklist item'], ['title' => 'Second checklist item']],
                ]]]]);
        }
        foreach ($slugs as $slug) {
            $response = $this->getDefaultServiceDetail($slug)->assertOk()->assertSee('Included '.$slug)
                ->assertSee('/storage/'.$slug.'.jpg')->assertSee('Photo '.$slug)
                ->assertSee('First paragraph')->assertSee('Second paragraph')
                ->assertSeeInOrder(['First checklist item', 'Second checklist item']);
            foreach (array_diff($slugs, [$slug]) as $other) {
                $response->assertDontSee('Included '.$other);
            }
        }
    }

    public function test_content_is_escaped_and_unsafe_images_are_not_rendered(): void
    {
        PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => true,
            'content' => ['sections' => [['key' => 'whats_included', 'title' => '<script>alert(1)</script>',
                'image' => 'javascript:alert(1)', 'items' => [['description' => 'Description-only point']]]]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('javascript:alert(1)', false)
            ->assertSee('Description-only point')->assertDontSee('physical-page-1.jpg');
    }

    public function test_default_content_remains_until_an_active_matching_section_is_saved(): void
    {
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()->assertSee('Officers on site.');
        $page = PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => false,
            'content' => ['sections' => [['key' => 'whats_included', 'title' => 'Unpublished overview']]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertSee('Officers on site.')->assertDontSee('Unpublished overview');
        $page->update(['is_active' => true, 'content' => ['sections' => [['key' => 'whats_included', 'title' => '', 'items' => []]]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertDontSee('Officers on site.')
            ->assertDontSee('data-section-key="whats_included"', false);
    }
}
