<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_and_footer_link_render_with_all_contents_anchors(): void
    {
        $response = $this->get('/privacy-policy')->assertOk()
            ->assertSee('<title>Privacy Policy | GAGE</title>', false)
            ->assertSee('We do not sell your personal information.')
            ->assertDontSee('./index.html');
        foreach (range(1, 10) as $section) {
            $response->assertSee('href="#privacy-'.$section.'"', false)
                ->assertSee('id="privacy-'.$section.'"', false);
        }
        $this->assertSame(1, substr_count($response->getContent(), '<main '));
        $this->get('/')->assertOk()->assertSee('href="'.route('frontend.privacy-policy').'"', false)
            ->assertDontSee('subject=Privacy%20policy');
    }
}
