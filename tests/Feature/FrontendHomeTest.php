<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\Solution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_projects_section_reads_its_key_and_case_sensitive_statistics(): void
    {
        PageContent::factory()->create([
            'page' => 'home', 'is_active' => true,
            'content' => ['sections' => [['key' => 'PROJECTS & CLIENTS', 'title' => 'Our island projects', 'subtitle' => 'Updated project summary', 'Number' => 47, 'number' => 33]]],
        ]);
        $this->get('/')->assertOk()->assertSee('Our island projects')->assertSee('Updated project summary')
            ->assertSee('>47</strong>', false)->assertSee('>33</strong>', false)->assertSee('assets/map.png');
    }

    public function test_home_partner_carousel_uses_home_page_logos(): void
    {
        $page = PageContent::factory()->create([
            'page' => 'home', 'is_active' => true,
            'content' => ['partners' => [['name' => 'Home Partner', 'logo' => '/storage/pages/1/partners/home.png']]],
        ]);
        PageContent::factory()->create([
            'page' => 'about', 'is_active' => true,
            'content' => ['partners' => [['name' => 'About Partner', 'logo' => '/storage/pages/2/partners/about.png']]],
        ]);
        $this->get('/')->assertOk()->assertSee('/storage/pages/1/partners/home.png')
            ->assertSee('Trusted by leading resorts, banks and diplomatic missions')
            ->assertDontSee('/storage/pages/2/partners/about.png')->assertDontSee('>Home Partner<', false);
        $page->update(['content' => ['partners' => []]]);
        $this->get('/')->assertOk()->assertDontSee('Trusted by leading resorts, banks and diplomatic missions');
    }

    public function test_solution_partner_carousel_uses_its_own_page_logos(): void
    {
        $page = PageContent::factory()->create([
            'page' => 'solutions', 'is_active' => true,
            'content' => ['partners' => [['name' => 'Home Partner', 'logo' => '/storage/pages/1/partners/home.png']]],
        ]);
        PageContent::factory()->create([
            'page' => 'about', 'is_active' => true,
            'content' => ['partners' => [['name' => 'About Partner', 'logo' => '/storage/pages/2/partners/about.png']]],
        ]);
        $solution = Solution::factory()->create(['page_content_id' => $page->id]);
        $this->get($solution->detailPath())->assertOk()->assertSee('/storage/pages/1/partners/home.png')
            ->assertSee('Trusted by leading resorts, banks and diplomatic missions')
            ->assertDontSee('/storage/pages/2/partners/about.png')->assertDontSee('>Home Partner<', false);
        $page->update(['content' => ['partners' => []]]);
        $this->get($solution->detailPath())->assertOk()->assertDontSee('Trusted by leading resorts, banks and diplomatic missions');
    }

    public function test_home_renders_blade_content_and_seo_metadata(): void
    {
        $response = $this->get('/?utm_source=test');

        $response->assertOk()->assertViewIs('frontend.pages.home')
            ->assertSee('Protecting', false)
            ->assertSee('name="description"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('href="'.url('/').'"', false)
            ->assertDontSee('data-page=', false)
            ->assertDontSee('./public/assets/', false)
            ->assertDontSee('.html"', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h1 '));
        $this->assertSame(1, substr_count($response->getContent(), '<main '));
        preg_match('/<link rel="canonical" href="([^"]+)"/', $response->getContent(), $canonical);
        $this->assertSame(url('/'), $canonical[1]);
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $schema);
        $this->assertSame('Organization', json_decode($schema[1], true, flags: JSON_THROW_ON_ERROR)['@type']);
    }

    public function test_home_assets_and_section_links_exist(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match_all('/(?:src|href)="'.preg_quote(url('/'), '/').'\/(assets\/[^"]+|styles\.css[^"]*|frontend\.(?:css|js)[^"]*)"/', $html, $assets);
        $this->assertNotEmpty($assets[1]);
        foreach ($assets[1] as $asset) {
            $this->assertFileExists(public_path(explode('?', $asset)[0]));
        }
        preg_match_all('/href="'.preg_quote(url('/'), '/').'#([^"]+)"/', $html, $anchors);
        foreach ($anchors[1] as $anchor) {
            $this->assertStringContainsString('id="'.$anchor.'"', $html);
        }
        $this->get('/frontend')->assertStatus(301)->assertRedirect('/');
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
