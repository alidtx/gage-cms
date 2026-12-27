<?php

namespace Tests\Feature;

use App\Models\Industry;
use App\Models\PageContent;
use App\Models\Solution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class IndustryTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_industries_have_their_own_navigation_listing_and_detail_pages(): void
    {
        Solution::factory()->create(['slug' => 'resorts', 'title' => 'Resort security']);
        $page = PageContent::factory()->create([
            'content' => ['hero' => ['title_line_1' => 'Protecting island resorts']],
            'meta' => ['meta_title' => 'Hospitality | GAGE'],
        ]);
        $industry = Industry::factory()->create(['title' => 'Hospitality', 'slug' => 'resorts', 'image_path' => 'industries/hotel.jpg', 'page_content_id' => $page->id]);
        Industry::factory()->create(['title' => 'Private industry', 'slug' => 'private', 'page_content_id' => PageContent::factory()->create(['is_active' => false])]);

        $this->get('/about')->assertOk()->assertSeeInOrder(['/solutions/resorts', '/industries', '/industries/resorts', 'Hospitality'], false)
            ->assertDontSee('Private industry');
        $this->get('/industries')->assertOk()->assertSee('Industries | GAGE')->assertSee('industries/hotel.jpg', false)
            ->assertSee('Explore industry')->assertDontSee('/industries/private', false);
        $this->get('/industries/resorts')->assertOk()->assertSee('Hospitality | GAGE')->assertSee('Protecting island resorts')->assertSee('>Industries</a>', false);
        $this->get('/solutions/resorts')->assertOk()->assertDontSee('Protecting island resorts');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/industries</loc>', false)->assertSee('/industries/resorts', false)->assertDontSee('/industries/private', false);
        $this->get('/industries/private')->assertNotFound();
        $this->get('/industries/unknown')->assertNotFound();

        $page->update(['is_active' => false]);
        $this->get('/industries/resorts')->assertNotFound();
        $this->get('/industries')->assertSee('Industries will be available soon.')->assertDontSee('/industries/resorts', false);
        $this->get('/sitemap.xml')->assertDontSee('/industries/resorts', false);
        $page->update(['is_active' => true]);
        $industry->delete();
        $this->get('/industries/resorts')->assertNotFound();
        $this->get('/about')->assertDontSee('/industries/resorts', false);
    }

    public function test_industry_management_requires_cms_permissions(): void
    {
        $this->get(route('backend.industries.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        config(['access.user_manager_id' => 0]);
        $this->get(route('backend.industries.index'))->assertForbidden();
        $this->post(route('backend.industries.store'))->assertForbidden();
    }

    public function test_industry_has_independent_content_publication_and_image_management(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        $solution = Solution::factory()->create(['slug' => 'island-resorts']);
        $data = ['title' => 'Island Resorts', 'slug' => '', 'is_active' => false];
        $this->post(route('backend.industries.store'), [...$data, 'image' => UploadedFile::fake()->image('island.jpg')])
            ->assertSessionHasNoErrors()->assertRedirect(route('backend.industries.index'));
        $industry = Industry::sole();
        $this->assertSame('island-resorts', $industry->slug);
        $page = $industry->pageContent;
        $this->assertFalse($page->is_active);
        $this->assertNotSame($solution->page_content_id, $page->id);
        $image = $industry->image_path;
        Storage::disk('public')->assertExists($image);
        $this->post(route('backend.industries.page', $industry))->assertRedirect(route('backend.pages.edit', $page));
        $this->get(route('backend.pages.edit', $page))->assertInertia(fn (Assert $view) => $view
            ->where('pageContent.industry_title', 'Island Resorts')->has('pageContent.content.sections', 5)
            ->where('pageContent.solution_url', null));

        $this->put(route('backend.pages.update', $page), [
            'name' => $page->name, 'slug' => $page->page, 'is_active' => true,
            'content' => ['hero' => ['title_line_1' => 'Custom industry heading']],
        ])->assertSessionHasNoErrors();
        $this->get(route('backend.industries.index'))->assertInertia(fn (Assert $view) => $view
            ->component('Backend/Industry/Index')->where('industries.0.is_active', true)
            ->missing('industries.0.short_description')->missing('industries.0.sort_order'));
        $url = route('backend.industries.update', $industry);
        $this->put($url, [...$data, 'title' => 'Resorts', 'image' => UploadedFile::fake()->image('new.png')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($image);
        $industry->refresh();
        $this->assertSame('island-resorts', $industry->slug);
        $this->assertSame('Custom industry heading', $industry->pageContent->content['hero']['title_line_1']);
        $this->assertFalse($industry->pageContent->is_active);
        $this->put($url, [...$data, 'remove_image' => true])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($industry->image_path);
        $this->delete(route('backend.industries.destroy', $industry))->assertRedirect(route('backend.industries.index'));
        $this->assertSoftDeleted($industry);
        $this->assertSoftDeleted($page);
        $this->assertModelExists($solution);
        $this->assertTrue($solution->pageContent->is_active);
    }

    public function test_invalid_and_duplicate_industries_do_not_create_pages(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create());
        Industry::factory()->create(['slug' => 'hotels']);
        $this->post(route('backend.industries.store'), [
            'title' => '', 'slug' => 'hotels', 'is_active' => 'invalid', 'image' => UploadedFile::fake()->create('invalid.pdf'),
        ])->assertSessionHasErrors(['title', 'slug', 'is_active', 'image']);
        $this->assertDatabaseCount('industries', 1);
        $this->assertDatabaseCount('page_contents', 1);
    }
}
