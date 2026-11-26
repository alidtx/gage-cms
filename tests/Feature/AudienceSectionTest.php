<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AudienceSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_page_renders_its_own_cards_in_order_with_optional_descriptions(): void
    {
        $slugs = ['gage-security-detail', 'gage-fire-safety-detail', 'gage-technology-detail'];
        foreach ($slugs as $index => $slug) {
            PageContent::factory()->create(['page' => $index === 1 ? str_replace('-', '_', $slug) : $slug,
                'is_active' => true, 'content' => ['sections' => [[
                    'key' => 'who_we_serve', 'type' => 'cards', 'title' => 'Audience '.$slug,
                    'subtitle' => 'Our customers', 'items' => [
                        ['title' => 'First card '.$slug, 'icon' => 'hotel'],
                        ['title' => 'Second card', 'description' => 'Customer description', 'icon' => 'bank'],
                    ],
                ]]]]);
        }
        foreach ($slugs as $slug) {
            $response = $this->getDefaultServiceDetail($slug)->assertOk()->assertSee('Audience '.$slug)
                ->assertSeeInOrder(['First card '.$slug, 'Second card'])->assertSee('Customer description');
            foreach (array_diff($slugs, [$slug]) as $other) {
                $response->assertDontSee('Audience '.$other);
            }
        }
    }

    public function test_empty_saved_section_hides_content_and_inactive_section_keeps_defaults(): void
    {
        $page = PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => false,
            'content' => ['sections' => [['key' => 'who_we_serve', 'title' => 'Hidden audience']]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()->assertSee('Protection for every kind of property.')
            ->assertDontSee('Hidden audience');
        $page->update(['is_active' => true, 'content' => ['sections' => [['key' => 'who_we_serve', 'items' => []]]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()->assertDontSee('Protection for every kind of property.')
            ->assertDontSee('data-section-key="who_we_serve"', false);
    }

    public function test_font_awesome_markup_renders_only_safe_classes_in_both_sections(): void
    {
        PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => true,
            'content' => ['sections' => [
                ['key' => 'who_we_serve', 'items' => [
                    ['title' => 'Homes', 'icon' => '<i class="fa-solid fa-house" onclick="alert(123)"></i>'],
                    ['title' => 'Companies', 'icon' => 'fa-solid fa-building'],
                ]],
                ['key' => 'whats_included', 'items' => [['title' => 'Protection', 'icon' => 'fa-solid fa-shield']]],
            ]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()
            ->assertSee('<i class="fa-solid fa-house" aria-hidden="true"></i>', false)
            ->assertSee('<i class="fa-solid fa-building" aria-hidden="true"></i>', false)
            ->assertSee('<i class="fa-solid fa-shield" aria-hidden="true"></i>', false)
            ->assertDontSee('onclick="alert(123)"', false)
            ->assertSee('font-awesome/6.5.1/css/all.min.css', false);
    }

    public function test_card_content_and_icons_are_escaped(): void
    {
        PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => true,
            'content' => ['sections' => [['key' => 'who_we_serve', 'title' => 'Audience', 'items' => [
                ['title' => '<script>alert(1)</script>', 'icon' => '<img src=x onerror=alert(1)>'],
            ]]]]]);
        $this->getDefaultServiceDetail('gage-security-detail')->assertOk()->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<img src=x', false);
    }
}
