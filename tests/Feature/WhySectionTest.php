<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhySectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_why_section_uses_its_page_specific_key(): void
    {
        $pages = [
            ['gage-security-detail', 'why_gage_security', 'WHY GAGE SECURITY'],
            ['gage-fire-safety-detail', 'why_gage_fire_safety', 'WHY GAGE FIRE SAFETY'],
            ['gage-technology-detail', 'why_gage_technology', 'WHY GAGE TECHNOLOGY'],
        ];
        foreach ($pages as [$slug, $key, $label]) {
            PageContent::factory()->create(['page' => str_replace('-', '_', $slug), 'is_active' => true,
                'content' => ['sections' => [
                    ['key' => 'why_gage', 'title' => 'Wrong generic section'],
                    ['key' => $key, 'title' => 'Benefits '.$key, 'items' => [
                        ['title' => 'First benefit', 'icon' => 'fa-solid fa-shield'],
                        ['title' => 'Second benefit', 'description' => '<script>alert(1)</script>'],
                    ]],
                ]]]);
        }
        foreach ($pages as [$slug, $key, $label]) {
            $response = $this->getDefaultServiceDetail($slug)->assertOk()->assertSee($label)->assertSee('Benefits '.$key)
                ->assertSeeInOrder(['First benefit', 'Second benefit'])->assertSee('<script>alert(1)</script>')
                ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Wrong generic section')
                ->assertSee('<i class="fa-solid fa-shield" aria-hidden="true"></i>', false);
            foreach ($pages as [$otherSlug, $otherKey]) {
                if ($otherSlug !== $slug) {
                    $response->assertDontSee('Benefits '.$otherKey);
                }
            }
        }
    }
}
