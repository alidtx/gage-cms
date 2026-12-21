<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\User;
use App\Services\FrontendHero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_section_and_card_images_upload_reorder_replace_and_remove(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $sections = [
            ['type' => 'text_image', 'title' => 'Overview', 'image_alt' => 'Our officers'],
            ['type' => 'image_cards', 'items' => [['title' => 'Patrol', 'image_alt' => 'Patrol team']]],
        ];
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections]),
            'section_images' => [
                ['image' => UploadedFile::fake()->image('overview.jpg')],
                ['items' => [UploadedFile::fake()->image('patrol.png')]],
            ]])->assertSessionHasNoErrors();
        $sections = $page->fresh()->content['sections'];
        $overviewPath = substr($sections[0]['image'], 9);
        $cardPath = substr($sections[1]['items'][0]['image'], 9);
        Storage::disk('public')->assertExists([$overviewPath, $cardPath]);
        $this->assertSame('Patrol team', $sections[1]['items'][0]['image_alt']);

        $sections = array_reverse($sections);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections])])->assertSessionHasNoErrors();
        $this->assertSame($sections, $page->fresh()->content['sections']);
        Storage::disk('public')->assertExists([$overviewPath, $cardPath]);

        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections]),
            'section_images' => [['items' => [UploadedFile::fake()->image('new.png')]]]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($cardPath);
        $sections = $page->fresh()->content['sections'];
        $newPath = substr($sections[0]['items'][0]['image'], 9);
        Storage::disk('public')->assertExists($newPath);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => []])])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing([$overviewPath, $newPath]);
    }

    public function test_section_images_reject_invalid_files_and_ignore_orphan_uploads(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put', 'content' => json_encode(['sections' => []])];
        $this->post('/backend/pages/'.$page->id, [...$data, 'section_images' => [
            ['image' => UploadedFile::fake()->create('bad.svg', 1, 'image/svg+xml'),
                'items' => [UploadedFile::fake()->image('large.jpg')->size(5121)]],
        ]])->assertSessionHasErrors(['section_images.0.image', 'section_images.0.items.0']);
        $this->post('/backend/pages/'.$page->id, [...$data, 'section_images' => [
            ['image' => UploadedFile::fake()->image('orphan.png')],
        ]])->assertSessionHasNoErrors();
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_team_photos_upload_preserve_replace_and_validate(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $team = [['name' => 'Ahmed', 'image' => 'https://example.com/old.jpg']];
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['team' => $team]), 'team_photos' => [UploadedFile::fake()->image('photo.jpg')]])->assertSessionHasNoErrors();
        $team = $page->fresh()->content['team'];
        $path = substr($team[0]['image'], strlen('/storage/'));
        Storage::disk('public')->assertExists($path);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['team' => $team])])->assertSessionHasNoErrors();
        $this->assertSame($team, $page->fresh()->content['team']);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['team' => $team]), 'team_photos' => [UploadedFile::fake()->create('bad.txt', 10, 'text/plain')]])->assertSessionHasErrors('team_photos.0');
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['team' => $team]), 'team_photos' => [UploadedFile::fake()->image('new.png')]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $newPath = substr($page->fresh()->content['team'][0]['image'], strlen('/storage/'));
        Storage::disk('public')->assertExists($newPath);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['team' => []])])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_partner_logos_upload_preserve_replace_and_validate(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $team = [['name' => 'Ahmed', 'logo' => 'https://example.com/old.jpg']];
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['partners' => $team]), 'partner_logos' => [UploadedFile::fake()->image('photo.jpg')]])->assertSessionHasNoErrors();
        $team = $page->fresh()->content['partners'];
        $path = substr($team[0]['logo'], strlen('/storage/'));
        Storage::disk('public')->assertExists($path);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['partners' => $team])])->assertSessionHasNoErrors();
        $this->assertSame($team, $page->fresh()->content['partners']);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['partners' => $team]), 'partner_logos' => [UploadedFile::fake()->create('bad.txt', 10, 'text/plain')]])->assertSessionHasErrors('partner_logos.0');
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['partners' => $team]), 'partner_logos' => [UploadedFile::fake()->image('new.png')]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $newPath = substr($page->fresh()->content['partners'][0]['logo'], strlen('/storage/'));
        Storage::disk('public')->assertExists($newPath);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['partners' => []])])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_hero_video_upload_preservation_replacement_and_removal(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create(['page' => 'home']);
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $this->post('/backend/pages/'.$page->id, [...$data, 'hero_video' => UploadedFile::fake()->create('hero.mp4', 100, 'video/mp4')])->assertSessionHasNoErrors();
        $url = $page->fresh()->content['hero']['video_url'];
        $path = substr($url, strlen('/storage/'));
        Storage::disk('public')->assertExists($path);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => '{}'])->assertSessionHasNoErrors();
        $this->assertSame($url, $page->fresh()->content['hero']['video_url']);
        $this->post('/backend/pages/'.$page->id, [...$data, 'hero_video' => UploadedFile::fake()->create('new.webm', 100, 'video/webm')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $newPath = substr($page->fresh()->content['hero']['video_url'], strlen('/storage/'));
        Storage::disk('public')->assertExists($newPath);
        $this->post('/backend/pages/'.$page->id, [...$data, 'remove_hero_video' => true])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($newPath);
        $this->assertArrayNotHasKey('video_url', $page->fresh()->content['hero']);
    }

    public function test_invalid_or_oversized_hero_videos_are_rejected(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create(['page' => 'home']);
        $this->actingAs(User::factory()->cmsManager()->create());
        foreach ([UploadedFile::fake()->create('bad.txt', 10, 'text/plain'), UploadedFile::fake()->create('large.mp4', 20481, 'video/mp4')] as $file) {
            $this->post('/backend/pages/'.$page->id, ['_method' => 'put', 'name' => $page->name, 'slug' => $page->page, 'hero_video' => $file])->assertSessionHasErrors('hero_video');
        }
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_custom_section_and_item_fields_persist_and_can_be_removed(): void
    {
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $sections = [['key' => 'services', 'title' => 'Services', 'button_label' => 'Learn more', 'columns' => 3,
            'items' => [['title' => 'Support', 'price' => 25, 'available' => true, 'note' => 'Any time']]]];
        $data = ['name' => $page->name, 'slug' => $page->page];
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections])])->assertSessionHasNoErrors();
        $this->assertSame($sections, $page->fresh()->content['sections']);
        unset($sections[0]['button_label'], $sections[0]['items'][0]['price']);
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections])])->assertSessionHasNoErrors();
        $this->assertSame($sections, $page->fresh()->content['sections']);
    }

    public function test_single_map_location_can_be_updated_and_invalid_maps_are_rejected(): void
    {
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page];
        $map = ['name' => 'Headquarters', 'address' => 'Male, Maldives', 'embed_url' => 'https://www.google.com/maps/embed?pb=test', 'directions_url' => 'https://maps.google.com/?q=Male'];
        foreach (['Headquarters', 'Updated Office'] as $name) {
            $map['name'] = $name;
            $this->put('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['map' => $map])])->assertSessionHasNoErrors();
            $this->assertSame($map, $page->fresh()->content['map']);
        }
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => ['map' => [$map, $map]]])->assertSessionHasErrors('content.map');
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => ['map' => ['embed_url' => 'https://example.com/embed', 'directions_url' => 'javascript:alert(1)']]])
            ->assertSessionHasErrors(['content.map.embed_url', 'content.map.directions_url']);
        $this->assertSame($map, $page->fresh()->content['map']);
    }

    public function test_faqs_can_be_saved_reordered_removed_and_validated(): void
    {
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page];
        $faqs = [['question' => 'How does it work?', 'answer' => 'Contact our team.'], ['question' => 'Where?', 'answer' => 'Maldives.']];
        foreach ([$faqs, array_reverse($faqs), [$faqs[0]], []] as $items) {
            $this->put('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['faqs' => $items])])->assertSessionHasNoErrors();
            $this->assertSame($items, $page->fresh()->content['faqs']);
        }
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => ['faqs' => [['question' => '', 'answer' => []]]]])
            ->assertSessionHasErrors(['content.faqs.0.question', 'content.faqs.0.answer']);
        $this->assertSame([], $page->fresh()->content['faqs']);
    }

    public function test_create_and_edit_page_without_category_and_preserve_content(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create())->post('/backend/pages', ['name' => 'About Us'])
            ->assertSessionHasNoErrors();
        $page = PageContent::firstOrFail();
        $this->assertSame('about_us', $page->page);
        $this->assertSame([], $page->content);
        $this->withoutVite()->get('/backend/pages/'.$page->id.'/edit')->assertInertia(fn (Assert $view) => $view
            ->component('Backend/PageContent/Edit')->where('pageContent.slug', 'about_us')->missing('categories'));
        $content = ['hero' => ['title_line_1' => 'About', 'trust_badges' => ['Trusted']],
            'sections' => [['title' => 'Our story', 'items' => [['title' => 'History']]]],
            'team' => [['name' => 'Alex', 'tags' => ['Director']]], 'partners' => [['name' => 'Partner']],
            'contact' => ['email' => 'hi@example.com'], 'custom' => ['keep' => true]];
        $meta = ['meta_title' => 'About us', 'primary_color' => '#2563eb'];
        $data = ['name' => 'Our Company', 'slug' => 'about_us', 'content' => json_encode($content),
            'meta' => json_encode($meta), 'is_active' => false, 'is_featured' => true, 'sort_order' => 2];
        $this->post('/backend/pages/'.$page->id, [...$data, '_method' => 'put'])
            ->assertSessionHasNoErrors()->assertRedirect('/backend/pages/'.$page->id.'/edit');
        $this->assertSame($content, $page->fresh()->content);
        $this->assertSame($meta, $page->fresh()->meta);
        $this->assertFalse($page->fresh()->is_active);
        $this->assertTrue($page->fresh()->is_featured);
        $this->put('/backend/pages/'.$page->id, [...$data, 'content' => '{}'])->assertSessionHasNoErrors();
        $this->assertSame([], $page->fresh()->content);
    }

    public function test_underscore_slugs_can_be_updated_and_duplicates_are_rejected(): void
    {
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->put('/backend/pages/'.$page->id, ['name' => 'Our Company', 'slug' => 'our_company'])->assertSessionHasNoErrors();
        $this->assertSame('our_company', $page->fresh()->page);
        $this->post('/backend/pages', ['name' => 'Our Company'])->assertSessionHasErrors('slug');
        $this->post('/backend/pages', ['name' => 'Invalid', 'slug' => 'bad__slug'])->assertSessionHasErrors('slug');
    }

    public function test_page_listing_search_pagination_stats_and_legacy_content(): void
    {
        $legacy = PageContent::create(['page' => 'legacy-page', 'content' => ['existing' => 'preserved']]);
        PageContent::factory()->count(12)->create(['name' => 'Company page', 'sort_order' => 1]);
        PageContent::factory()->create(['is_active' => false, 'is_featured' => true, 'sort_order' => 2]);
        PageContent::factory()->create()->delete();
        $this->actingAs(User::factory()->cmsManager()->create())->withoutVite()->get('/backend/pages')->assertInertia(fn (Assert $view) => $view
            ->component('Backend/PageContent/Index')->has('pages.data', 12)->where('pages.total', 14)
            ->where('stats.total', 14)->where('stats.active', 13)->where('stats.inactive', 1)->where('stats.featured', 1)->missing('categories'));
        $this->get('/backend/pages?page=2')->assertInertia(fn (Assert $view) => $view->has('pages.data', 2));
        $this->get('/backend/pages?search=legacy')->assertInertia(fn (Assert $view) => $view
            ->where('pages.total', 1)->where('pages.data.0.name', 'legacy-page'));
        $this->put('/backend/pages/'.$legacy->id, ['name' => 'Legacy', 'slug' => 'legacy-page'])->assertSessionHasNoErrors();
        $this->assertSame(['existing' => 'preserved'], $legacy->fresh()->content);
    }

    public function test_hero_image_can_be_removed_and_replaced_without_restoring_template_image(): void
    {
        Storage::fake();
        $page = PageContent::factory()->create(['page' => 'gage-security-detail', 'is_active' => true]);
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $url = '/backend/pages/'.$page->id;
        $this->post($url, [...$data, 'image' => UploadedFile::fake()->image('hero.png')])->assertSessionHasNoErrors();
        $oldImage = $page->fresh()->media;
        $this->post($url, [...$data, 'remove_image' => true])->assertSessionHasNoErrors();
        $this->assertNull($page->fresh()->media_id);
        Storage::assertMissing($oldImage->src);
        $hero = app(FrontendHero::class)->forPage($page->page);
        $this->assertNull($hero['image']);
        $this->assertNull(FrontendHero::merge(['image' => ['src' => 'default.jpg']], $hero)['image']);
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->assertTrue($page->fresh()->content['hero']['image_hidden']);
        $this->post($url, [...$data, 'image' => UploadedFile::fake()->image('replacement.png'), 'remove_image' => true])->assertSessionHasNoErrors();
        $this->assertNotNull($page->fresh()->media_id);
        $this->assertFalse($page->fresh()->content['hero']['image_hidden']);
        Storage::assertExists($page->fresh()->media->src);
    }

    public function test_page_images_status_and_soft_delete(): void
    {
        Storage::fake();
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $this->get('/backend/pages/'.$page->id.'/image')->assertNotFound();
        $this->post('/backend/pages/'.$page->id, [...$data, 'image' => UploadedFile::fake()->image('hero.png')])->assertSessionHasNoErrors();
        $oldImage = $page->fresh()->media;
        Storage::assertExists($oldImage->src);
        $this->get('/backend/pages/'.$page->id.'/image')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->post('/backend/pages/'.$page->id, $data)->assertSessionHasNoErrors();
        $this->assertSame($oldImage->id, $page->fresh()->media_id);
        $this->post('/backend/pages/'.$page->id, [...$data, 'image' => UploadedFile::fake()->image('new.png')])->assertSessionHasNoErrors();
        Storage::assertMissing($oldImage->src);
        $image = $page->fresh()->media;
        $this->from('/backend/pages')->patch('/backend/pages/'.$page->id.'/active')->assertRedirect('/backend/pages');
        $this->assertFalse($page->fresh()->is_active);
        $this->delete('/backend/pages/'.$page->id)->assertRedirect('/backend/pages');
        $this->assertSoftDeleted($page);
        Storage::assertExists($image->src);
        $this->get('/backend/pages/'.$page->id.'/edit')->assertNotFound();
    }

    public function test_invalid_page_data_is_rejected(): void
    {
        Storage::fake();
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create())->post('/backend/pages', [
            'name' => '', 'slug' => $page->page, 'content' => '{broken', 'meta' => 'bad',
            'is_active' => 'bad', 'sort_order' => -1,
            'image' => UploadedFile::fake()->create('bad.svg', 10, 'image/svg+xml'),
        ])->assertSessionHasErrors(['name', 'slug', 'content', 'meta', 'is_active', 'sort_order', 'image']);
        $this->post('/backend/pages', ['name' => 'Test', 'content' => ['sections' => 'bad'],
            'image' => UploadedFile::fake()->image('large.png')->size(5121)])
            ->assertSessionHasErrors(['content.sections', 'image']);
        $this->assertDatabaseCount('page_contents', 1);
        $this->assertSame([], Storage::allFiles());
    }

    public function test_guests_and_missing_pages_are_protected(): void
    {
        $page = PageContent::factory()->create();
        $this->get('/backend/pages')->assertRedirect('/login');
        $this->get('/backend/pages/'.$page->id.'/edit')->assertRedirect('/login');
        $this->get('/backend/pages/'.$page->id.'/image')->assertRedirect('/login');
        $this->post('/backend/pages', [])->assertRedirect('/login');
        $this->put('/backend/pages/'.$page->id, [])->assertRedirect('/login');
        $this->patch('/backend/pages/'.$page->id.'/active')->assertRedirect('/login');
        $this->delete('/backend/pages/'.$page->id)->assertRedirect('/login');
        $this->assertNotSoftDeleted($page);
        $this->actingAs(User::factory()->cmsManager()->create())->get('/backend/pages/99999/edit')->assertNotFound();
    }
}
