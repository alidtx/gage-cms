<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_pages_show_the_custom_design_with_a_404_status(): void
    {
        foreach (['/this-page-does-not-exist', '/news/missing-news-article'] as $url) {
            $this->get($url)->assertNotFound()->assertSee('Page not found.')
                ->assertSee('<title>Page Not Found | GAGE</title>', false)
                ->assertSee('href="'.route('contact.create').'"', false)
                ->assertSee('Explore GAGE Security')->assertDontSee('./public/')->assertDontSee('.html"', false);
        }
        $this->getJson('/this-page-does-not-exist')->assertNotFound()->assertJsonStructure(['message']);
    }
}
