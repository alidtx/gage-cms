<?php

namespace App\Services;

use App\Models\PageContent;
use App\Models\Solution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class SolutionContent
{
    /** @return array<string, mixed> */
    public function defaults(?PageContent $source = null): array
    {
        $defaults = config('solutions.template');
        $content = $source?->content ?? [];
        $sections = collect($content['sections'] ?? []);
        foreach ($defaults['sections'] as $section) {
            if (! $sections->contains('key', $section['key'])) {
                $sections->push($section);
            }
        }

        return array_replace($defaults, $content, [
            'hero' => array_replace_recursive($defaults['hero'], $content['hero'] ?? []),
            'sections' => $sections->all(),
        ]);
    }

    public function createPage(Solution $solution, ?PageContent $source = null): PageContent
    {
        $copies = [];
        try {
            return DB::transaction(function () use ($solution, $source, &$copies): PageContent {
                $locked = Solution::lockForUpdate()->findOrFail($solution->id);
                if ($locked->pageContent) {
                    return $locked->pageContent;
                }
                $source ??= PageContent::where('page', 'solutions')->first();
                $page = PageContent::create([
                    'name' => $solution->title,
                    'page' => 'solution_'.$solution->id.'_'.Str::lower(Str::random(8)),
                    'is_active' => false, 'content' => $this->defaults($source), 'meta' => $source?->meta ?? [],
                ]);
                $content = $page->content;
                array_walk_recursive($content, function (&$value) use ($source, $page, &$copies): void {
                    if (! $source || ! is_string($value) || ! str_starts_with($value, '/storage/pages/'.$source->id.'/') || str_contains($value, '..')) {
                        return;
                    }
                    $path = substr($value, 9);
                    if (! Storage::disk('public')->exists($path)) {
                        return;
                    }
                    $folder = dirname(substr($path, strlen('pages/'.$source->id.'/')));
                    $target = 'pages/'.$page->id.'/'.$folder.'/'.Str::uuid().'.'.pathinfo($path, PATHINFO_EXTENSION);
                    if (! Storage::disk('public')->copy($path, $target)) {
                        throw new RuntimeException('Unable to copy solution image.');
                    }
                    $copies[] = ['public', $target];
                    $value = '/storage/'.$target;
                });
                $page->content = $content;
                if ($source?->media && Storage::exists($source->media->src)) {
                    $target = 'pages/'.$page->id.'/'.Str::uuid().'.'.$source->media->extension;
                    if (! Storage::copy($source->media->src, $target)) {
                        throw new RuntimeException('Unable to copy solution hero image.');
                    }
                    $copies[] = [null, $target];
                    $media = $source->media->replicate();
                    $media->fill(['src' => $target, 'fileable_id' => $page->id, 'fileable_type' => PageContent::class])->save();
                    $page->media_id = $media->id;
                }
                $page->save();
                $locked->update(['page_content_id' => $page->id]);
                $solution->setAttribute('page_content_id', $page->id);
                $solution->setRelation('pageContent', $page);

                return $page;
            });
        } catch (Throwable $exception) {
            foreach ($copies as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }
            throw $exception;
        }
    }
}
