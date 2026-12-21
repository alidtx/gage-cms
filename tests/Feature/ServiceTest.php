<?php

namespace Tests\Feature;

use App\Models\Entity;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_filters_services_and_preserves_pagination(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        Service::factory()->count(13)->create(['title' => 'Security service']);
        Service::factory()->create(['title' => 'Different title', 'slug' => 'security-special']);
        Service::factory()->create(['title' => 'Technology']);

        $this->get('/backend/services?search=Security')->assertInertia(fn (Assert $page) => $page
            ->component('Backend/Service/Index')->where('filters.search', 'Security')
            ->where('services.total', 14)->has('services.data', 12)
            ->where('services.next_page_url', fn ($url) => str_contains($url, 'search=Security')));
        $this->get('/backend/services?search=Security&page=2')->assertInertia(fn (Assert $page) => $page->has('services.data', 2));
        $this->get('/backend/services?search=missing')->assertInertia(fn (Assert $page) => $page->where('services.total', 0));
        $this->get('/backend/services?search=')->assertInertia(fn (Assert $page) => $page->where('services.total', 15));
        $this->get('/backend/services?search[]=invalid')->assertSessionHasErrors('search');
    }

    public function test_font_awesome_icons_save_render_and_clear_for_all_entities(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach (['gage_security', 'gage_fire_safety', 'gage_technology'] as $slug) {
            $entity = Entity::factory()->create(['slug' => $slug, 'is_active' => true]);
            $data = ['title' => 'Icon service', 'entity_id' => $entity->id, 'icon' => '<i class="fa-solid fa-house"></i>'];
            $this->post('/backend/services', $data)->assertSessionHasNoErrors();
            $service = Service::latest('id')->firstOrFail();
            $this->assertSame('fa-solid fa-house', $service->icon);
            $this->get('/'.str_replace('_', '-', $slug))->assertOk()
                ->assertSee('<i class="fa-solid fa-house" aria-hidden="true"></i>', false);
            $this->put('/backend/services/'.$service->id, [...$data, 'icon' => '<i class="fa-solid fa-house" onclick="alert(1)"></i>'])->assertSessionHasErrors('icon');
            $this->put('/backend/services/'.$service->id, [...$data, 'icon' => 'fa-solid fa-shield'])->assertSessionHasNoErrors();
            $this->assertSame('fa-solid fa-shield', $service->fresh()->icon);
            $this->put('/backend/services/'.$service->id, [...$data, 'icon' => ''])->assertSessionHasNoErrors();
            $this->assertNull($service->fresh()->icon);
        }
    }

    public function test_services_can_be_created_updated_and_deleted(): void
    {
        $entity = Entity::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['title' => 'Security', 'description' => 'Protection services', 'entity_id' => $entity->id];

        $this->post('/backend/services', $data)->assertSessionHasNoErrors()->assertRedirect('/backend/services');
        $service = Service::firstOrFail();
        $this->assertDatabaseHas('services', $data);

        $this->put('/backend/services/'.$service->id, ['title' => 'Safety', 'entity_id' => $entity->id])
            ->assertSessionHasNoErrors()->assertRedirect('/backend/services');
        $this->assertDatabaseHas('services', ['id' => $service->id, 'title' => 'Safety', 'entity_id' => $entity->id]);

        $this->delete('/backend/services/'.$service->id)->assertRedirect('/backend/services');
        $this->assertModelMissing($service);
    }

    public function test_image_is_preserved_replaced_served_and_deleted(): void
    {
        Storage::fake();
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->post('/backend/services', ['title' => 'Security', 'entity_id' => Entity::factory()->create()->id, 'icon' => UploadedFile::fake()->createWithContent('icon.svg', '<svg xmlns="http://www.w3.org/2000/svg"><path d="M0 0h10v10z"/></svg>')])
            ->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        $original = $service->media;
        Storage::assertExists($original->src);
        $this->get('/backend/services/'.$service->id.'/image')->assertOk()->assertHeader('Content-Type', 'image/svg+xml');

        $this->put('/backend/services/'.$service->id, ['title' => 'Safety', 'entity_id' => $service->entity_id])->assertSessionHasNoErrors();
        $this->assertSame($original->id, $service->fresh()->media_id);
        Storage::assertExists($original->src);

        $this->post('/backend/services/'.$service->id, ['_method' => 'put', 'title' => 'Safety', 'entity_id' => $service->entity_id, 'icon' => UploadedFile::fake()->createWithContent('replacement.svg', '<svg xmlns="http://www.w3.org/2000/svg"><circle r="5"/></svg>')])
            ->assertSessionHasNoErrors();
        $replacement = $service->fresh()->media;
        Storage::assertMissing($original->src);
        $this->assertModelMissing($original);
        Storage::assertExists($replacement->src);

        $this->delete('/backend/services/'.$service->id)->assertRedirect('/backend/services');
        Storage::assertMissing($replacement->src);
        $this->assertModelMissing($replacement);
    }

    public function test_invalid_fields_and_svg_are_rejected(): void
    {
        $entity = Entity::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->post('/backend/services', ['title' => 'Service'])->assertSessionHasErrors('entity_id');
        $data = ['title' => 'Service', 'entity_id' => $entity->id];
        $this->post('/backend/services', [...$data, 'description' => str_repeat('x', 161)])->assertSessionHasErrors('description');
        foreach (['<svg><script>alert(1)</script></svg>', '<svg onload="alert(1)"/>', '<html/>'] as $svg) {
            $this->post('/backend/services', [...$data, 'icon' => UploadedFile::fake()->createWithContent('bad.svg', $svg)])->assertSessionHasErrors('icon');
        }
        $this->post('/backend/services', [...$data, 'description' => str_repeat('x', 160)])->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        $this->put('/backend/services/'.$service->id, ['title' => 'Updated', 'entity_id' => null])->assertSessionHasErrors('entity_id');
        $entity->delete();
        $this->post('/backend/services', $data)->assertSessionHasErrors('entity_id');
    }

    public function test_index_lists_paginated_services_and_available_entities(): void
    {
        Service::factory()->count(13)->create();
        $entity = Entity::factory()->create();
        $latest = Service::factory()->for($entity)->create(['title' => 'Latest service']);

        $this->withoutVite()->actingAs(User::factory()->cmsManager()->create())->get('/backend/services')
            ->assertInertia(fn (Assert $page) => $page->component('Backend/Service/Index')
                ->has('services.data', 12)->where('services.total', 14)
                ->where('services.data.0.id', $latest->id)
                ->where('services.data.0.entity.name', $entity->name)->has('entities', 1));
        $this->get('/backend/services/'.$latest->id.'/image')->assertNotFound();
    }

    public function test_links_can_be_saved_updated_cleared_and_validated(): void
    {
        $data = ['title' => 'Linked service', 'entity_id' => Entity::factory()->create()->id, 'link' => '/gage-security'];
        $this->actingAs(User::factory()->cmsManager()->create())->post('/backend/services', $data)->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        $this->assertSame('/gage-security', $service->link);
        $this->put('/backend/services/'.$service->id, [...$data, 'link' => 'https://example.com/service'])->assertSessionHasNoErrors();
        $this->assertSame('https://example.com/service', $service->fresh()->link);
        $this->withoutVite()->get('/backend/services')->assertInertia(fn (Assert $page) => $page->where('services.data.0.link', 'https://example.com/service'));
        foreach (['javascript:alert(1)', '//example.com', 'invalid link'] as $link) {
            $this->put('/backend/services/'.$service->id, [...$data, 'link' => $link])->assertSessionHasErrors('link');
        }
        $this->put('/backend/services/'.$service->id, [...$data, 'link' => ''])->assertSessionHasNoErrors();
        $this->assertNull($service->fresh()->link);
    }

    public function test_guests_cannot_manage_services_or_access_images(): void
    {
        $service = Service::factory()->create();

        $this->get('/backend/services')->assertRedirect('/login');
        $this->post('/backend/services', ['title' => 'Unauthorized'])->assertRedirect('/login');
        $this->put('/backend/services/'.$service->id, ['title' => 'Unauthorized'])->assertRedirect('/login');
        $this->delete('/backend/services/'.$service->id)->assertRedirect('/login');
        $this->get('/backend/services/'.$service->id.'/image')->assertRedirect('/login');
        $this->assertDatabaseCount('services', 1);
        $this->assertDatabaseHas('services', ['id' => $service->id, 'title' => $service->title]);
    }
}
