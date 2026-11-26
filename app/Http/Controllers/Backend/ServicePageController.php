<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ServicePageController extends Controller
{
    public function store(Service $service): RedirectResponse
    {
        abort_unless($service->detailPath(), 422);
        $copies = [];
        try {
            $page = DB::transaction(function () use ($service, &$copies): PageContent {
                $locked = Service::lockForUpdate()->findOrFail($service->id);
                if ($locked->pageContent) {
                    return $locked->pageContent;
                }
                $slug = str_replace('_', '-', $service->entity->slug).'-detail';
                $default = PageContent::with('media')->where('is_active', true)->whereIn('page', [$slug, str_replace('-', '_', $slug)])->orderBy('id')->first();
                $page = PageContent::create([
                    'name' => $service->title, 'page' => 'service_'.$service->id.'_'.Str::lower(Str::random(8)),
                    'is_active' => false, 'content' => $default?->content ?? [], 'meta' => $default?->meta ?? [],
                ]);
                $content = $page->content;
                $content['hero']['title_line_1'] = $service->title;
                $content['hero']['subtitle'] = $service->description ?? '';
                $content['sections'] ??= [
                    ['key' => 'whats_included', 'type' => 'text_image', 'title' => '', 'subtitle' => '', 'items' => []],
                    ['key' => 'who_we_serve', 'type' => 'cards', 'title' => '', 'subtitle' => '', 'items' => []],
                    ['key' => 'why_'.str_replace('-', '_', substr($slug, 0, -7)), 'type' => 'benefits', 'title' => '', 'items' => []],
                ];
                array_walk_recursive($content, function (&$value) use ($default, $page, &$copies): void {
                    if (! $default || ! is_string($value) || ! str_starts_with($value, '/storage/pages/'.$default->id.'/') || str_contains($value, '..')) {
                        return;
                    }
                    $source = substr($value, 9);
                    if (! Storage::disk('public')->exists($source)) {
                        return;
                    }
                    $folder = dirname(substr($source, strlen('pages/'.$default->id.'/')));
                    $target = 'pages/'.$page->id.'/'.$folder.'/'.Str::uuid().'.'.pathinfo($source, PATHINFO_EXTENSION);
                    if (! Storage::disk('public')->copy($source, $target)) {
                        throw new \RuntimeException('Unable to copy page image.');
                    }
                    $copies[] = ['public', $target];
                    $value = '/storage/'.$target;
                });
                $page->content = $content;
                $page->meta = [];
                if ($default?->media && Storage::exists($default->media->src)) {
                    $target = 'pages/'.$page->id.'/'.Str::uuid().'.'.$default->media->extension;
                    if (! Storage::copy($default->media->src, $target)) {
                        throw new \RuntimeException('Unable to copy hero image.');
                    }
                    $copies[] = [null, $target];
                    $media = $default->media->replicate();
                    $media->fill(['src' => $target, 'fileable_id' => $page->id, 'fileable_type' => PageContent::class])->save();
                    $page->media_id = $media->id;
                }
                $page->save();
                $locked->update(['page_content_id' => $page->id]);

                return $page;
            });
        } catch (Throwable $exception) {
            foreach ($copies as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }
            throw $exception;
        }

        return to_route('backend.pages.edit', $page);
    }
}
