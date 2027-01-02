<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\Solution;
use App\Models\User;
use Database\Seeders\SolutionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_publish_and_delete_a_solution(): void
    {
        Storage::fake('public');
        $this->get(route('backend.solutions.index'))->assertRedirect(route('login'));
        $this->post(route('backend.solutions.store'), [])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['title' => 'Banks and Missions', 'slug' => '', 'short_description' => 'Tailored protection.', 'sort_order' => 3, 'is_active' => false];
        $icon = UploadedFile::fake()->createWithContent('bank.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>');
        $this->post(route('backend.solutions.store'), [...$data, 'image' => $icon])->assertSessionHasNoErrors()->assertRedirect(route('backend.solutions.index'));
        $solution = Solution::firstOrFail();
        $this->assertSame('banks-and-missions', $solution->slug);
        $this->assertFalse($solution->pageContent->is_active);
        $this->assertCount(5, $solution->pageContent->content['sections']);
        Storage::disk('public')->assertExists($solution->image_path);
        $this->assertStringEndsWith('.svg', $solution->image_path);
        $this->get($solution->detailPath())->assertNotFound();
        $this->post(route('backend.solutions.page', $solution))->assertRedirect(route('backend.pages.edit', $solution->page_content_id));
        $this->get(route('backend.pages.edit', $solution->page_content_id))->assertInertia(fn (Assert $page) => $page->where('pageContent.solution_title', $solution->title)->where('pageContent.solution_url', '/solutions/banks-and-missions')->has('pageContent.solution_sections', 5));
        $oldImage = $solution->image_path;
        $this->put(route('backend.solutions.update', $solution), [...$data, 'slug' => 'bank-security', 'is_active' => true, 'remove_image' => true])->assertSessionHasNoErrors();
        $solution->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        $this->get($solution->detailPath())->assertOk()->assertSee('Physical security and patrols');
        $this->get('/solutions/banks-and-missions')->assertNotFound();
        $this->delete(route('backend.solutions.destroy', $solution))->assertRedirect(route('backend.solutions.index'));
        $this->assertSoftDeleted($solution);
        $this->get($solution->detailPath())->assertNotFound();
    }

    public function test_solution_slug_and_image_validation_reject_invalid_changes(): void
    {
        $solution = Solution::factory()->create(['slug' => 'banks']);
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['title' => 'Another', 'sort_order' => 0, 'is_active' => false];
        $this->post(route('backend.solutions.store'), [...$data, 'slug' => 'banks'])->assertSessionHasErrors('slug');
        $this->post(route('backend.solutions.store'), [...$data, 'slug' => '../private', 'image' => UploadedFile::fake()->create('icon.svg', 1, 'image/svg+xml')])->assertSessionHasErrors(['slug', 'image']);
        foreach ([
            UploadedFile::fake()->image('photo.png'),
            UploadedFile::fake()->createWithContent('invalid.svg', '<svg><script>alert(1)</script></svg>'),
            UploadedFile::fake()->createWithContent('large.svg', '<svg>'.str_repeat(' ', 65536).'</svg>'),
        ] as $file) {
            $this->post(route('backend.solutions.store'), [...$data, 'image' => $file])->assertSessionHasErrors('image');
        }
        $this->assertDatabaseCount('solutions', 1);
        $this->assertSame('banks', $solution->fresh()->slug);
    }

    public function test_existing_solution_photo_is_kept_until_replaced_with_an_svg_icon(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        $photo = 'solutions/old.png';
        Storage::disk('public')->put($photo, 'existing photo');
        $solution = Solution::factory()->create(['image_path' => $photo]);
        $url = route('backend.solutions.update', $solution);
        $data = ['title' => 'Hotels', 'sort_order' => 0, 'is_active' => true];
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->get('/solutions')->assertSee($photo, false);
        $icon = UploadedFile::fake()->createWithContent('hotel.svg', '<svg xmlns="http://www.w3.org/2000/svg"><path d="M0 0h12"/></svg>');
        $this->put($url, [...$data, 'image' => $icon])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($photo);
        $path = $solution->refresh()->image_path;
        $this->get('/solutions')->assertOk()->assertSee($path, false);
        $this->get('/')->assertOk()->assertSee($path, false);
    }

    public function test_initial_solutions_copy_existing_content_independently_and_import_is_idempotent(): void
    {
        Storage::fake('public');
        $source = PageContent::factory()->create(['page' => 'solutions', 'content' => ['hero' => ['title_line_1' => 'Original hero'], 'partners' => [['name' => 'Original brand', 'logo' => '']]]]);
        $path = 'pages/'.$source->id.'/partners/logo.png';
        Storage::disk('public')->put($path, 'image contents');
        $source->update(['content' => ['hero' => ['title_line_1' => 'Original hero'], 'partners' => [['name' => 'Original brand', 'logo' => '/storage/'.$path]]]]);
        $this->seed(SolutionSeeder::class);
        $this->assertDatabaseCount('solutions', 5);
        $solutions = Solution::with('pageContent')->ordered()->get();
        $this->assertCount(5, $solutions->pluck('page_content_id')->unique());
        foreach ($solutions as $solution) {
            $this->get($solution->detailPath())->assertOk()->assertSee('Original hero')->assertSee('Physical security and patrols');
            $logo = $solution->pageContent->content['partners'][0]['logo'];
            $this->assertStringStartsWith('/storage/pages/'.$solution->page_content_id.'/', $logo);
            Storage::disk('public')->assertExists(substr($logo, 9));
        }
        $first = $solutions->first();
        $content = $first->pageContent->content;
        $content['hero']['title_line_1'] = 'Only this solution';
        $first->pageContent->update(['content' => $content]);
        $this->seed(SolutionSeeder::class);
        $this->assertDatabaseCount('solutions', 5);
        $this->get($first->detailPath())->assertSee('Only this solution');
        $this->get($solutions[1]->detailPath())->assertDontSee('Only this solution')->assertSee('Original hero');
    }

    public function test_only_the_footer_limits_solutions_to_the_first_six(): void
    {
        Solution::factory()->create(['title' => 'Seventh solution', 'sort_order' => 7]);
        Solution::factory()->count(6)->create(['sort_order' => 1]);

        $html = $this->get('/about')->assertOk()->getContent();
        [$beforeFooter, $footer] = explode('<footer ', $html, 2);
        $this->assertStringContainsString('Seventh solution', $beforeFooter);
        $this->assertStringNotContainsString('Seventh solution', $footer);
        $this->assertSame(6, substr_count($footer, '/solutions/'));
    }

    public function test_public_listing_navigation_home_and_sitemap_follow_publication_and_order(): void
    {
        $later = Solution::factory()->create(['title' => 'Later Solution', 'slug' => 'later', 'sort_order' => 9]);
        $first = Solution::factory()->create(['title' => 'First Solution', 'slug' => 'first', 'sort_order' => 1]);
        $draft = Solution::factory()->create(['title' => 'Private Draft', 'slug' => 'private', 'page_content_id' => PageContent::factory()->create(['is_active' => false])]);
        $this->get('/solutions')->assertOk()->assertSee('Solutions | GAGE')->assertSeeInOrder(['First Solution', 'Later Solution'])->assertDontSee('Private Draft');
        $this->get('/solutions/first')->assertOk()->assertSee('>Solutions</a>', false);
        $this->get('/gage-security')->assertOk()->assertSee('SOLUTIONS WE DELIVER FOR')->assertSee('/solutions/first', false)->assertDontSee('Private Draft');
        $this->get('/')->assertOk()->assertSee('/solutions/first', false)->assertDontSee('/solutions/private', false)->assertDontSee('/industry', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/solutions</loc>', false)->assertSee('/solutions/first', false)->assertDontSee('/solutions/private', false)->assertDontSee('/industry', false);
        $first->pageContent->update(['is_active' => false]);
        $this->get($first->detailPath())->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/solutions/first', false);
        $later->pageContent->delete();
        $this->get($later->detailPath())->assertNotFound();
        $this->get('/solutions/unknown')->assertNotFound();
    }

    public function test_page_editor_changes_render_only_on_linked_solution_with_safe_links_and_seo(): void
    {
        $solution = Solution::factory()->create();
        $page = $solution->pageContent;
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->put(route('backend.pages.update', $page), [
            'name' => 'Renamed internal page', 'slug' => 'renamed_internal', 'is_active' => true,
            'content' => ['hero' => ['title_line_1' => 'Tailored bank protection'], 'sections' => [
                ['key' => 'companies', 'type' => 'cards', 'title' => 'Our companies', 'items' => [['category' => 'security', 'description' => "Bank patrols\nVault protection"]]],
                ['key' => 'cta', 'type' => 'cta', 'title' => 'Talk to us', 'button_text' => 'Unsafe', 'link' => 'javascript:alert(1)', 'items' => []],
            ], 'faqs' => [['question' => 'Bank FAQ?', 'answer' => 'Bank answer.']]],
            'meta' => ['meta_title' => 'Bank-specific SEO'],
        ])->assertSessionHasNoErrors();
        $this->get($solution->detailPath())->assertOk()->assertSee('Tailored bank protection')->assertSee('Bank patrols')->assertSee('Vault protection')->assertSee('Bank FAQ?')->assertSee('Bank-specific SEO')->assertDontSee('javascript:alert(1)', false)->assertDontSee('Island resorts face unique risks.');
    }
}
