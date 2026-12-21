<?php

namespace Tests\Feature;

use App\Models\PageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SectionSvgTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_reorder_replace_remove_and_frontend_rendering(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 0h24v24z"/></svg>';
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put'];
        $sections = [['key' => 'who_we_serve', 'items' => [['title' => 'Resorts'], ['title' => 'Banks', 'icon' => 'fa-solid fa-house']]]];
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => json_encode(['sections' => $sections]), 'section_icons' => [[UploadedFile::fake()->createWithContent('icon.svg', $svg)]]])->assertSessionHasNoErrors();
        $sections = $page->fresh()->content['sections'];
        $icon = $sections[0]['items'][0]['icon'];
        Storage::disk('public')->assertExists(substr($icon, 9));
        foreach (['who-we-serve', 'why-gage', 'whats-included'] as $component) {
            $this->assertStringContainsString('src="'.$icon.'"', view('frontend.components.'.$component, ['section' => $sections[0]])->render());
        }
        $sections[0]['items'] = array_reverse($sections[0]['items']);
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['sections' => $sections]])->assertSessionHasNoErrors();
        $this->assertSame($icon, $page->fresh()->content['sections'][0]['items'][1]['icon']);
        Storage::disk('public')->assertExists(substr($icon, 9));
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['sections' => $sections], 'section_icons' => [[1 => UploadedFile::fake()->createWithContent('new.svg', $svg)]]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($icon, 9));
        $sections = $page->fresh()->content['sections'];
        $replacement = $sections[0]['items'][1]['icon'];
        $sections[0]['items'][1]['icon'] = '';
        $this->post('/backend/pages/'.$page->id, [...$data, 'content' => ['sections' => $sections]])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($replacement, 9));
    }

    public function test_rejects_unsafe_and_oversized_files_and_ignores_orphan_uploads(): void
    {
        Storage::fake('public');
        $page = PageContent::factory()->create();
        $this->actingAs(User::factory()->cmsManager()->create());
        $data = ['name' => $page->name, 'slug' => $page->page, '_method' => 'put', 'content' => ['sections' => [['items' => [['title' => 'Test']]]]]];
        foreach (['<svg><script>alert(1)</script></svg>', '<svg onload="alert(1)"/>', '<svg><image href="https://example.com/a"/></svg>', '<?xml-stylesheet href="https://example.com/a"?><svg/>', 'not svg'] as $svg) {
            $this->post('/backend/pages/'.$page->id, [...$data, 'section_icons' => [[UploadedFile::fake()->createWithContent('icon.svg', $svg)]]])->assertSessionHasErrors('section_icons.0.0');
        }
        $this->post('/backend/pages/'.$page->id, [...$data, 'section_icons' => [[UploadedFile::fake()->create('large.svg', 65, 'image/svg+xml')]]])->assertSessionHasErrors('section_icons.0.0');
        $this->post('/backend/pages/'.$page->id, [...$data, 'section_icons' => [5 => [UploadedFile::fake()->createWithContent('icon.svg', '<svg/>')]]])->assertSessionHasNoErrors();
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
