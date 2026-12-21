<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroSlideshowTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_gallery_upload_order_removal_and_frontend_rendering(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach (['home', 'about'] as $slug) {
            $page = PageContent::factory()->create(['page' => $slug]);
            $data = ['_method' => 'put', 'name' => $page->name, 'slug' => $slug];
            $files = $slug === 'home'
                ? [UploadedFile::fake()->create('one.mp4', 100, 'video/mp4'), UploadedFile::fake()->create('two.webm', 100, 'video/webm')]
                : [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.png')];
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['hero' => ['slides' => [['url' => null, 'alt' => 'First'], ['url' => null, 'alt' => 'Second']]]]), 'hero_uploads' => $files])->assertSessionHasNoErrors();
            $slides = $page->fresh()->content['hero']['slides'];
            $this->assertCount(2, $slides);
            foreach ($slides as $slide) {
                Storage::disk('public')->assertExists(substr($slide['url'], 9));
            }
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => array_reverse($slides)]]])->assertSessionHasNoErrors();
            $this->assertSame(array_reverse($slides), $page->fresh()->content['hero']['slides']);
            $this->get($slug === 'home' ? '/' : '/about')->assertOk()->assertSee('data-hero-slideshow="'.($slug === 'home' ? 'video' : 'image').'"', false)->assertSeeInOrder([$slides[1]['url'], $slides[0]['url']], false);
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => []]]])->assertSessionHasNoErrors();
            foreach ($slides as $slide) {
                Storage::disk('public')->assertMissing(substr($slide['url'], 9));
            }
            $this->get($slug === 'home' ? '/' : '/about')->assertOk()->assertDontSee('data-hero-slideshow');
        }
    }

    public function test_page_specific_types_and_unowned_urls_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach (['home', 'about'] as $slug) {
            $page = PageContent::factory()->create(['page' => $slug]);
            $data = ['_method' => 'put', 'name' => $page->name, 'slug' => $slug];
            $file = $slug === 'home' ? UploadedFile::fake()->image('wrong.jpg') : UploadedFile::fake()->create('wrong.mp4', 100, 'video/mp4');
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => [['url' => null]]]], 'hero_uploads' => [$file]])->assertSessionHasErrors('hero_uploads.0');
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => [['url' => '/storage/pages/999/hero-images/other.jpg']]]]])->assertSessionHasErrors('content.hero.slides.0.url');
        }
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_existing_single_media_can_be_kept_as_the_first_slide(): void
    {
        Storage::fake();
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach (['home', 'about'] as $slug) {
            $page = PageContent::factory()->create(['page' => $slug]);
            $data = ['_method' => 'put', 'name' => $page->name, 'slug' => $slug];
            $upload = $slug === 'home'
                ? ['hero_video' => UploadedFile::fake()->create('original.mp4', 100, 'video/mp4')]
                : ['image' => UploadedFile::fake()->image('original.jpg')];
            $this->post('/backend/pages/'.$page->id, [...$data, ...$upload])->assertSessionHasNoErrors();
            $url = $slug === 'home' ? $page->fresh()->content['hero']['video_url'] : route('frontend.page-hero-image', $page);
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => [['url' => $url, 'alt' => 'Original']]]]])->assertSessionHasNoErrors();
            $this->get($slug === 'home' ? '/' : '/about')->assertOk()->assertSee($url, false)->assertSee('data-hero-slideshow', false);
        }
    }

    public function test_gallery_file_size_and_slide_count_limits(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach (['home', 'about'] as $slug) {
            $page = PageContent::factory()->create(['page' => $slug]);
            $data = ['_method' => 'put', 'name' => $page->name, 'slug' => $slug];
            $file = $slug === 'home' ? UploadedFile::fake()->create('large.mp4', 20481, 'video/mp4') : UploadedFile::fake()->image('large.jpg')->size(5121);
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => [['url' => null]]]], 'hero_uploads' => [$file]])->assertSessionHasErrors('hero_uploads.0');
            $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['hero' => ['slides' => array_fill(0, 11, ['url' => null])]]])->assertSessionHasErrors('content.hero.slides');
        }
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
