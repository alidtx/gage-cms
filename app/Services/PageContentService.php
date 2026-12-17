<?php

namespace App\Services;

use App\Models\PageContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PageContentService
{
    /** @param array<string, mixed> $data */
    public function save(PageContent $pageContent, array $data): void
    {
        $data['page'] = $data['slug'];
        unset($data['slug']);
        $data['content'] ??= $pageContent->content ?? [];
        $heroPaths = [];
        $oldSlides = data_get($pageContent->content, 'hero.slides', []);
        $sectionPaths = [];
        $oldSectionImages = $this->sectionImages($pageContent->content['sections'] ?? []);
        $partnerPaths = [];
        $oldPartners = $pageContent->content['partners'] ?? [];
        $teamPaths = [];
        $oldTeam = $pageContent->content['team'] ?? [];
        $upload = null;
        $videoPath = null;
        $oldVideo = $pageContent->content['hero']['video_url'] ?? null;
        $previous = $pageContent->media;
        try {
            DB::transaction(function () use ($pageContent, $data, &$upload, &$videoPath, &$teamPaths, &$partnerPaths, &$sectionPaths, &$heroPaths, $oldVideo): void {
                $pageContent->fill(collect($data)->except(['hero_uploads', 'image', 'remove_image', 'hero_video', 'remove_hero_video', 'team_photos', 'partner_logos', 'section_images', 'section_icons'])->all())->save();
                $content = $pageContent->content ?? [];
                foreach ($data['section_images'] ?? [] as $index => $images) {
                    if (! isset($content['sections'][$index])) {
                        continue;
                    }
                    if (($images['image'] ?? null) instanceof UploadedFile) {
                        $content['sections'][$index]['image'] = $this->storeSectionImage($pageContent, $images['image'], $sectionPaths);
                    }
                    foreach ($images['items'] ?? [] as $itemIndex => $image) {
                        if ($image instanceof UploadedFile && isset($content['sections'][$index]['items'][$itemIndex])) {
                            $content['sections'][$index]['items'][$itemIndex]['image'] = $this->storeSectionImage($pageContent, $image, $sectionPaths);
                        }
                    }
                }
                foreach ($data['section_icons'] ?? [] as $index => $icons) {
                    foreach ($icons as $itemIndex => $icon) {
                        if ($icon instanceof UploadedFile && isset($content['sections'][$index]['items'][$itemIndex])) {
                            $path = $icon->storeAs('pages/'.$pageContent->id.'/sections', Str::uuid().'.svg', 'public');
                            if (! $path) {
                                throw new \RuntimeException('Unable to store the section icon.');
                            }
                            $sectionPaths[] = $path;
                            $content['sections'][$index]['items'][$itemIndex]['icon'] = '/storage/'.$path;
                        }
                    }
                }
                foreach ($data['team_photos'] ?? [] as $index => $photo) {
                    if (! $photo instanceof UploadedFile || ! isset($content['team'][$index])) {
                        continue;
                    }
                    $path = $photo->store('pages/'.$pageContent->id.'/team', 'public');
                    if (! $path) {
                        throw new \RuntimeException('Unable to store the team photo.');
                    }
                    $teamPaths[] = $path;
                    $content['team'][$index]['image'] = '/storage/'.$path;
                }
                foreach ($data['partner_logos'] ?? [] as $index => $photo) {
                    if (! $photo instanceof UploadedFile || ! isset($content['partners'][$index])) {
                        continue;
                    }
                    $path = $photo->store('pages/'.$pageContent->id.'/partners', 'public');
                    if (! $path) {
                        throw new \RuntimeException('Unable to store the partner logo.');
                    }
                    $partnerPaths[] = $path;
                    $content['partners'][$index]['logo'] = '/storage/'.$path;
                }
                if (($data['hero_video'] ?? null) instanceof UploadedFile) {
                    $videoPath = $data['hero_video']->store('pages/'.$pageContent->id.'/hero-videos', 'public');
                    if (! $videoPath) {
                        throw new \RuntimeException('Unable to store the hero video.');
                    }
                    $content['hero']['video_url'] = '/storage/'.$videoPath;
                } elseif ($data['remove_hero_video'] ?? false) {
                    unset($content['hero']['video_url']);
                } elseif ($oldVideo) {
                    $content['hero']['video_url'] = $oldVideo;
                }
                if (($data['image'] ?? null) instanceof UploadedFile) {
                    $content['hero']['image_hidden'] = false;
                } elseif ($data['remove_image'] ?? false) {
                    $content['hero']['image_hidden'] = true;
                    $content['hero']['image_alt'] = '';
                    $pageContent->media_id = null;
                }
                if (array_key_exists('slides', $content['hero'] ?? [])) {
                    $slides = [];
                    foreach ($content['hero']['slides'] as $index => $slide) {
                        if (($data['hero_uploads'][$index] ?? null) instanceof UploadedFile) {
                            $folder = $pageContent->page === 'home' ? 'hero-videos' : 'hero-images';
                            $path = $data['hero_uploads'][$index]->store('pages/'.$pageContent->id.'/'.$folder, 'public');
                            if (! $path) {
                                throw new \RuntimeException('Unable to store hero media.');
                            }
                            $heroPaths[] = $path;
                            $slide['url'] = '/storage/'.$path;
                        }
                        if (! empty($slide['url'])) {
                            $slides[] = ['url' => $slide['url'], 'alt' => $slide['alt'] ?? ''];
                        }
                    }
                    $content['hero']['slides'] = $slides;
                    unset($content['hero']['video_url']);
                }
                $pageContent->update(['content' => $content]);
                if (($data['image'] ?? null) instanceof UploadedFile) {
                    $upload = MediaService::upload($data['image'], 'pages/'.$pageContent->id, 'PageContent Image', fileable: $pageContent);
                    $pageContent->update(['media_id' => $upload->id]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($heroPaths);
            Storage::disk('public')->delete($sectionPaths);
            Storage::disk('public')->delete($teamPaths);
            Storage::disk('public')->delete($partnerPaths);
            if ($videoPath) {
                Storage::disk('public')->delete($videoPath);
            }
            if ($upload) {
                Storage::delete($upload->src);
            }
            throw $exception;
        }

        if (array_key_exists('slides', $pageContent->content['hero'] ?? [])) {
            $kept = array_column($pageContent->content['hero']['slides'], 'url');
            foreach (array_filter([...array_column($oldSlides, 'url'), $oldVideo]) as $oldUrl) {
                $prefix = '/storage/pages/'.$pageContent->id.'/hero-'; 
                if (str_starts_with($oldUrl, $prefix) && ! str_contains($oldUrl, '..') && ! in_array($oldUrl, $kept, true)) {
                    Storage::disk('public')->delete(substr($oldUrl, strlen('/storage/')));
                }
            }
        }

        $currentSectionImages = $this->sectionImages($pageContent->content['sections'] ?? []);
        $sectionPrefix = '/storage/pages/'.$pageContent->id.'/sections/';
        foreach ($oldSectionImages as $oldImage) {
            if (str_starts_with($oldImage, $sectionPrefix)
                && basename($oldImage) === substr($oldImage, strlen($sectionPrefix))
                && ! in_array($oldImage, $currentSectionImages, true)) {
                Storage::disk('public')->delete(substr($oldImage, strlen('/storage/')));
            }
        }

        $currentImages = array_column($pageContent->content['team'] ?? [], 'image');
        $teamPrefix = '/storage/pages/'.$pageContent->id.'/team/';
        foreach (array_column($oldTeam, 'image') as $oldImage) {
            if (is_string($oldImage) && str_starts_with($oldImage, $teamPrefix)
                && basename($oldImage) === substr($oldImage, strlen($teamPrefix))
                && ! in_array($oldImage, $currentImages, true)) {
                Storage::disk('public')->delete(substr($oldImage, strlen('/storage/')));
            }
        }

        $currentImages = array_column($pageContent->content['partners'] ?? [], 'logo');
        $partnerPrefix = '/storage/pages/'.$pageContent->id.'/partners/';
        foreach (array_column($oldPartners, 'logo') as $oldImage) {
            if (is_string($oldImage) && str_starts_with($oldImage, $partnerPrefix)
                && basename($oldImage) === substr($oldImage, strlen($partnerPrefix))
                && ! in_array($oldImage, $currentImages, true)) {
                Storage::disk('public')->delete(substr($oldImage, strlen('/storage/')));
            }
        }

        $prefix = '/storage/pages/'.$pageContent->id.'/hero-videos/';
        if (is_string($oldVideo) && ($videoPath || ($data['remove_hero_video'] ?? false))
            && str_starts_with($oldVideo, $prefix) && basename($oldVideo) === substr($oldVideo, strlen($prefix))) {
            Storage::disk('public')->delete(substr($oldVideo, strlen('/storage/')));
        }

        if (($upload || ($data['remove_image'] ?? false)) && $previous && $previous->fileable_type === PageContent::class && $previous->fileable_id === $pageContent->id) {
            MediaService::delete($previous);
        }
    }

    /** @param list<string> $paths */
    private function storeSectionImage(PageContent $page, UploadedFile $image, array &$paths): string
    {
        $path = $image->store('pages/'.$page->id.'/sections', 'public');
        if (! $path) {
            throw new \RuntimeException('Unable to store the section image.');
        }
        $paths[] = $path;

        return '/storage/'.$path;
    }

    /**
     * @param  array<int, array<string, mixed>>  $sections
     * @return list<string>
     */
    private function sectionImages(array $sections): array
    {
        $images = [];
        foreach ($sections as $section) {
            foreach ([$section, ...($section['items'] ?? [])] as $entry) {
                if (is_string($entry['icon'] ?? null)) {
                    $images[] = $entry['icon'];
                }
                if (is_string($entry['image'] ?? null)) {
                    $images[] = $entry['image'];
                }
            }
        }

        return $images;
    }

    public function delete(PageContent $pageContent): void
    {
        $pageContent->delete();
    }
}
