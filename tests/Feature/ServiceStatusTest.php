<?php

namespace Tests\Feature;

use App\Models\Entity;
use App\Models\PageContent;
use App\Models\Service;
use App\Models\User;
use App\Services\SiteMapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_status_updates_linked_page_and_public_visibility(): void
    {
        $entity = Entity::factory()->create(['slug' => 'gage_security', 'is_active' => true]);
        $page = PageContent::factory()->create(['is_active' => true]);
        $service = Service::factory()->for($entity)->create(['page_content_id' => $page->id, 'description' => 'Protection']);
        $this->actingAs(User::factory()->cmsManager()->create());

        foreach ([false, true] as $active) {
            $this->put(route('backend.services.update', $service), [
                'title' => $service->title, 'entity_id' => $entity->id, 'is_active' => $active,
            ])->assertSessionHasNoErrors()->assertRedirect(route('backend.services.index'));

            $this->assertDatabaseHas('services', ['id' => $service->id, 'is_active' => $active]);
            $this->assertDatabaseHas('page_contents', ['id' => $page->id, 'is_active' => $active]);
            if ($active) {
                $this->get($service->detailPath())->assertOk();
                $this->get('/gage-security')->assertSee($service->title);
                $this->assertStringContainsString($service->detailPath(), app(SiteMapService::class)->document()['xml']);
            } else {
                $this->get($service->detailPath())->assertNotFound();
                $this->get('/gage-security')->assertDontSee($service->title);
                $this->assertStringNotContainsString($service->detailPath(), app(SiteMapService::class)->document()['xml']);
            }
        }
    }

    public function test_inactive_service_can_be_created_without_a_page_and_linking_a_page_synchronizes_it(): void
    {
        $entity = Entity::factory()->create();
        $data = ['title' => 'Disabled service', 'entity_id' => $entity->id, 'is_active' => false];
        $this->actingAs(User::factory()->cmsManager()->create())->post(route('backend.services.store'), $data)->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        $this->assertFalse($service->is_active);
        $page = PageContent::factory()->create(['is_active' => true]);

        $this->put(route('backend.services.update', $service), [...$data, 'page_content_id' => $page->id])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('page_contents', ['id' => $page->id, 'is_active' => false]);
    }

    public function test_invalid_status_does_not_change_service_or_page(): void
    {
        $page = PageContent::factory()->create(['is_active' => true]);
        $service = Service::factory()->for(Entity::factory())->create(['page_content_id' => $page->id]);

        $this->actingAs(User::factory()->cmsManager()->create())->put(route('backend.services.update', $service), [
            'title' => $service->title, 'entity_id' => $service->entity_id, 'is_active' => 'invalid',
        ])->assertSessionHasErrors('is_active');

        $this->assertDatabaseHas('services', ['id' => $service->id, 'is_active' => true]);
        $this->assertDatabaseHas('page_contents', ['id' => $page->id, 'is_active' => true]);
    }

    public function test_unrelated_edits_do_not_publish_a_draft_page(): void
    {
        $page = PageContent::factory()->create(['is_active' => false]);
        $service = Service::factory()->for(Entity::factory())->create(['page_content_id' => $page->id]);

        $this->actingAs(User::factory()->cmsManager()->create())->put(route('backend.services.update', $service), [
            'title' => 'Updated title', 'entity_id' => $service->entity_id, 'is_active' => true,
            'page_content_id' => $page->id,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('page_contents', ['id' => $page->id, 'is_active' => false]);
    }
}
