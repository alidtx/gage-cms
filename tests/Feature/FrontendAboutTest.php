<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendAboutTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_displays_saved_partner_logos_without_name_captions(): void
    {
        $page = PageContent::factory()->create([
            'page' => 'about', 'is_active' => true,
            'content' => ['partners' => [
                ['name' => 'Example Partner', 'logo' => '/storage/pages/1/partners/logo.png'],
                ['name' => 'Missing Logo', 'logo' => ''],
            ]],
        ]);
        $response = $this->get('/about')->assertOk()
            ->assertSee('/storage/pages/1/partners/logo.png')
            ->assertSee('alt="Example Partner"', false)
            ->assertDontSee('>Example Partner<', false)
            ->assertDontSee('Missing Logo');
        $this->assertSame(1, substr_count($response->getContent(), '/storage/pages/1/partners/logo.png'));
        $page->update(['content' => ['partners' => []]]);
        $this->get('/about')->assertOk()->assertDontSee('Trusted global brands, installed and supported locally.');
    }

    public function test_about_uses_saved_team_and_hides_an_empty_team(): void
    {
        $page = PageContent::factory()->create([
            'page' => 'about', 'is_active' => true,
            'content' => ['team' => [['name' => 'Test Leader', 'role' => 'Director', 'bio' => 'Our leader biography.', 'image' => '/storage/pages/1/team/photo.jpg']]],
        ]);
        $this->get('/about')->assertOk()->assertSee('Test Leader')->assertSee('Our leader biography.')
            ->assertSee('/storage/pages/1/team/photo.jpg');
        $page->update(['content' => ['team' => []]]);
        $this->get('/about')->assertOk()->assertDontSee('Leadership you can reach.');
    }

    public function test_about_design_renders_with_shared_layout_seo_and_local_assets(): void
    {
        $response = $this->get('/about')->assertOk()->assertViewIs('frontend.pages.about')
            ->assertSee('<title>About GAGE | Experts in Safety &amp; Security</title>', false)
            ->assertSee('rel="canonical" href="'.url('/about').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertDontSee('.html"', false)->assertDontSee('./public/', false);
        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, '<h1 '));
        $this->assertSame(1, substr_count($html, '<main '));
        preg_match_all('/src="'.preg_quote(url('/'), '/').'\/(assets\/[^"]+)"/', $html, $assets);
        $this->assertNotEmpty($assets[1]);
        foreach ($assets[1] as $path) {
            $this->assertFileExists(public_path($path));
        }
        $this->get('/')->assertSee('href="'.route('frontend.about').'"', false);
    }
}
