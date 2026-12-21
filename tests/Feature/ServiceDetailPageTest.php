<?php

namespace Tests\Feature;

use App\Models\Entity;
use App\Models\PageContent;
use App\Models\Service;
use App\Models\User;
use App\Services\SiteMapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDetailPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_custom_draft_and_deleted_pages_for_each_entity(): void
    {
        foreach (['security', 'fire-safety', 'technology'] as $theme) {
            $entity = Entity::factory()->create(['slug' => 'gage_'.str_replace('-', '_', $theme), 'is_active' => true]);
            PageContent::factory()->create(['page' => 'gage_'.str_replace('-', '_', $theme).'_detail', 'is_active' => true, 'content' => ['hero' => ['title_line_1' => 'Default '.$theme]]]);
            $service = Service::factory()->create(['entity_id' => $entity->id, 'title' => 'Service '.$theme]);
            $other = Service::factory()->create(['entity_id' => $entity->id]);
            $this->get($service->detailPath())->assertOk()->assertSee('Default '.$theme);
            $page = PageContent::factory()->create(['page' => 'arbitrary_'.$theme, 'is_active' => true, 'content' => ['hero' => ['title_line_1' => 'Custom '.$theme], 'sections' => [['key' => 'who_we_serve', 'type' => 'cards', 'title' => 'Unique audience '.$theme, 'items' => []]], 'faqs' => [['question' => 'Custom question?', 'answer' => 'Custom answer']]], 'meta' => ['meta_title' => 'Custom SEO '.$theme]]);
            $service->update(['page_content_id' => $page->id]);
            $this->get($service->detailPath())->assertOk()->assertSee('Custom '.$theme)->assertSee('Unique audience '.$theme)->assertSee('Custom answer')->assertSee('Custom SEO '.$theme)->assertDontSee('Default '.$theme)->assertDontSee('WHAT’S INCLUDED');
            $this->get($other->detailPath())->assertOk()->assertSee('Default '.$theme)->assertDontSee('Custom question?');
            $page->update(['page' => 'renamed_'.$theme, 'is_active' => false]);
            $this->get($service->detailPath())->assertOk()->assertSee('Default '.$theme);
            $page->update(['is_active' => true]);
            $this->get($service->detailPath())->assertOk()->assertSee('Custom '.$theme);
            $page->delete();
            $this->get($service->detailPath())->assertOk()->assertSee('Default '.$theme);
        }
    }

    public function test_slugs_are_scoped_and_cards_use_generated_urls(): void
    {
        $entity = Entity::factory()->create(['slug' => 'gage_security', 'is_active' => true]);
        $service = Service::factory()->create(['entity_id' => $entity->id, 'title' => 'Physical Security', 'link' => '/old']);
        $this->get('/gage-security')->assertOk()->assertSee($service->detailPath(), false);
        $this->get('/gage-technology/services/'.$service->slug)->assertNotFound();
        $entity->update(['is_active' => false]);
        $this->get($service->detailPath())->assertNotFound();
        $this->get('/gage-security-detail')->assertStatus(301)->assertRedirect('/gage-security');
        $this->get('/gage-fire-safety-detail')->assertStatus(301)->assertRedirect('/gage-fire-safety');
        $this->get('/gage-technology-detail')->assertStatus(301)->assertRedirect('/gage-technology');
    }

    public function test_cms_slug_validation_and_page_relationship(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        $entity = Entity::factory()->create(['slug' => 'gage_security']);
        $data = ['title' => 'Event Security', 'entity_id' => $entity->id];
        $this->post('/backend/services', $data)->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        $this->assertSame('event-security', $service->slug);
        $this->post('/backend/services', $data)->assertSessionHasErrors('slug');
        $this->put('/backend/services/'.$service->id, [...$data, 'slug' => '../bad'])->assertSessionHasErrors('slug');
        $page = PageContent::factory()->create();
        $this->put('/backend/services/'.$service->id, [...$data, 'page_content_id' => $page->id])->assertSessionHasNoErrors();
        $this->post('/backend/services', [...$data, 'slug' => 'other-service', 'page_content_id' => $page->id])->assertSessionHasErrors('page_content_id');
        $this->assertSame($page->id, $service->fresh()->page_content_id);
    }

    public function test_create_content_is_authenticated_idempotent_and_starts_as_draft(): void
    {
        $entity = Entity::factory()->create(['slug' => 'gage_security', 'is_active' => true]);
        $service = Service::factory()->create(['entity_id' => $entity->id]);
        $default = PageContent::factory()->create(['page' => 'gage_security_detail', 'is_active' => true, 'content' => ['sections' => [['key' => 'who_we_serve', 'title' => 'Copied audience']]]]);
        $this->post('/backend/services/'.$service->id.'/page')->assertRedirect('/login');
        $this->actingAs(User::factory()->cmsManager()->create())->post('/backend/services/'.$service->id.'/page')->assertRedirect();
        $page = $service->fresh()->pageContent;
        $this->assertFalse($page->is_active);
        $this->assertSame('Copied audience', $page->content['sections'][0]['title']);
        $this->post('/backend/services/'.$service->id.'/page')->assertRedirect(route('backend.pages.edit', $page));
        $this->assertDatabaseCount('page_contents', 2);
        $page->update(['content' => []]);
        $this->assertSame('Copied audience', $default->fresh()->content['sections'][0]['title']);
    }

    public function test_sitemap_contains_service_urls(): void
    {
        $entity = Entity::factory()->create(['slug' => 'gage_security', 'is_active' => true]);
        $service = Service::factory()->create(['entity_id' => $entity->id]);
        $this->assertStringContainsString($service->detailPath(), app(SiteMapService::class)->document()['xml']);
        $entity->update(['is_active' => false]);
        $this->assertStringNotContainsString($service->detailPath(), app(SiteMapService::class)->document()['xml']);
    }
}
