<?php

namespace Tests\Feature;

use App\Models\UrlRedirect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class UrlRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_cms_crud_normalization_and_cache_invalidation(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->get('/old-security')->assertNotFound();
        $data = ['source_path' => config('app.url').'/old-security/', 'destination' => '/gage-security', 'status_code' => 301, 'is_active' => true];
        $this->post('/backend/url-redirects', $data)->assertSessionHasNoErrors()->assertRedirect('/backend/url-redirects');
        $redirect = UrlRedirect::firstOrFail();
        $this->assertSame('/old-security', $redirect->source_path);
        $this->get('/old-security')->assertStatus(301)->assertRedirect('/gage-security');
        $this->get('/old-security/')->assertStatus(301);
        $this->get('/old-security/child')->assertNotFound();
        $this->get('/backend/url-redirects?search=old-security')->assertInertia(fn (Assert $page) => $page->component('Backend/UrlRedirect/Index')->has('redirects.data', 1));
        $this->put('/backend/url-redirects/'.$redirect->id, [...$data, 'destination' => '/about', 'status_code' => 302])->assertSessionHasNoErrors();
        $this->get('/old-security')->assertStatus(302)->assertRedirect('/about');
        $this->put('/backend/url-redirects/'.$redirect->id, [...$data, 'is_active' => false])->assertSessionHasNoErrors();
        $this->get('/old-security')->assertNotFound();
        $this->put('/backend/url-redirects/'.$redirect->id, $data)->assertSessionHasNoErrors();
        $this->get('/old-security')->assertStatus(301);
        $this->delete('/backend/url-redirects/'.$redirect->id)->assertRedirect('/backend/url-redirects');
        $this->assertModelMissing($redirect);
        $this->get('/old-security')->assertNotFound();
    }

    public function test_queries_fragments_external_destinations_and_head_requests(): void
    {
        UrlRedirect::factory()->create(['source_path' => '/about', 'destination' => 'https://example.com/new?campaign=new#details', 'status_code' => 302]);
        $this->get('/about?campaign=old&utm_source=email')->assertStatus(302)
            ->assertRedirect('https://example.com/new?campaign=new&utm_source=email#details');
        $this->head('/about')->assertStatus(302);
        $this->post('/about')->assertStatus(405);
    }

    public function test_only_authenticated_users_can_manage_redirects(): void
    {
        $redirect = UrlRedirect::factory()->create();
        $this->get('/backend/url-redirects')->assertRedirect('/login');
        $this->post('/backend/url-redirects', [])->assertRedirect('/login');
        $this->put('/backend/url-redirects/'.$redirect->id, [])->assertRedirect('/login');
        $this->delete('/backend/url-redirects/'.$redirect->id)->assertRedirect('/login');
        $this->assertModelExists($redirect);
    }

    #[TestWith(['/backend/pages', '/about', 'source_path'])]
    #[TestWith(['/login', '/about', 'source_path'])]
    #[TestWith(['/assets/logo.png', '/about', 'source_path'])]
    #[TestWith(['https://other.example/old', '/about', 'source_path'])]
    #[TestWith(['/old?x=1', '/about', 'source_path'])]
    #[TestWith(['/old#fragment', '/about', 'source_path'])]
    #[TestWith(['/old', 'javascript:alert(1)', 'destination'])]
    #[TestWith(['/old', '//example.com', 'destination'])]
    #[TestWith(['/old', '/old?x=1', 'destination'])]
    #[TestWith(['/old', '/a/../old', 'destination'])]
    #[TestWith(['/old', '/%2fexample.com', 'destination'])]
    #[TestWith(['/old', '/new%0d%0aLocation:evil', 'destination'])]
    public function test_invalid_redirects_are_rejected(string $source, string $destination, string $field): void
    {
        $this->actingAs(User::factory()->cmsManager()->create())->post('/backend/url-redirects', [
            'source_path' => $source, 'destination' => $destination, 'status_code' => 301, 'is_active' => true,
        ])->assertSessionHasErrors($field);
        $this->assertDatabaseCount('url_redirects', 0);
    }

    public function test_duplicates_and_loops_are_rejected_and_chains_warn(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        UrlRedirect::factory()->create(['source_path' => '/first', 'destination' => '/second']);
        $data = ['source_path' => '/second', 'destination' => '/third', 'status_code' => 301, 'is_active' => true];
        $this->post('/backend/url-redirects', $data)->assertSessionHasNoErrors();
        $this->post('/backend/url-redirects', [...$data, 'source_path' => '/second/'])->assertSessionHasErrors('source_path');
        $this->post('/backend/url-redirects', [...$data, 'source_path' => '/third', 'destination' => config('app.url').'/first'])->assertSessionHasErrors('destination');
        $this->get('/backend/url-redirects?search=first')->assertInertia(fn (Assert $page) => $page->where('redirects.data.0.has_chain', true));
        $this->get('/first')->assertStatus(301)->assertRedirect('/second');
        $second = UrlRedirect::where('source_path', '/second')->firstOrFail();
        $this->put('/backend/url-redirects/'.$second->id, [...$data, 'destination' => '/first'])->assertSessionHasErrors('destination');
    }

    public function test_reserved_paths_and_corrupt_loops_never_redirect(): void
    {
        UrlRedirect::factory()->create(['source_path' => '/backend/url-redirects', 'destination' => '/about']);
        UrlRedirect::factory()->create(['source_path' => '/api/old', 'destination' => '/about']);
        UrlRedirect::factory()->create(['source_path' => '/assets/missing.png', 'destination' => '/about']);
        UrlRedirect::factory()->create(['source_path' => '/cycle-a', 'destination' => '/cycle-b']);
        UrlRedirect::factory()->create(['source_path' => '/cycle-b', 'destination' => '/cycle-a']);
        $this->get('/backend/url-redirects')->assertRedirect('/login');
        $this->get('/api/old')->assertNotFound();
        $this->get('/assets/missing.png')->assertNotFound();
        $this->get('/cycle-a')->assertNotFound();
    }
}
