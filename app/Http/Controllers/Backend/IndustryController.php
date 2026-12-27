<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveIndustryRequest;
use App\Models\Industry;
use App\Models\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class IndustryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Backend/Industry/Index', [
            'industries' => Industry::with('pageContent:id,is_active')->orderBy('id')->get()->map(fn (Industry $industry) => [
                ...$industry->only(['id', 'title', 'slug']),
                'is_active' => (bool) $industry->pageContent?->is_active,
                'url' => $industry->detailPath(),
                'image_url' => $industry->image_path ? Storage::disk('public')->url($industry->image_path) : null,
            ]),
        ]);
    }

    public function store(SaveIndustryRequest $request): RedirectResponse
    {
        return $this->save($request, new Industry);
    }

    public function update(SaveIndustryRequest $request, Industry $industry): RedirectResponse
    {
        return $this->save($request, $industry);
    }

    private function save(SaveIndustryRequest $request, Industry $industry): RedirectResponse
    {
        $uploaded = null;
        try {
            $obsoleteImage = DB::transaction(function () use ($request, $industry, &$uploaded): ?string {
                if ($industry->exists) {
                    $industry = Industry::lockForUpdate()->findOrFail($industry->id);
                }
                $industry->fill($request->safe()->only(['title', 'slug']));
                $oldImage = $industry->image_path;
                if ($request->hasFile('image')) {
                    $uploaded = $request->file('image')->store('industries', 'public');
                    if (! $uploaded) {
                        throw ValidationException::withMessages(['image' => 'The image could not be saved.']);
                    }
                    $industry->image_path = $uploaded;
                } elseif ($request->boolean('remove_image')) {
                    $industry->image_path = null;
                }
                $industry->save();
                $industry->ensurePage()->update(['is_active' => $request->boolean('is_active')]);

                return $oldImage !== $industry->image_path ? $oldImage : null;
            });
        } catch (Throwable $exception) {
            if ($uploaded) {
                Storage::disk('public')->delete($uploaded);
            }
            throw $exception;
        }

        if ($obsoleteImage) {
            Storage::disk('public')->delete($obsoleteImage);
        }

        return to_route('backend.industries.index');
    }

    public function page(Industry $industry): RedirectResponse
    {
        $page = DB::transaction(fn (): PageContent => Industry::lockForUpdate()->findOrFail($industry->id)->ensurePage());

        return to_route('backend.pages.edit', $page);
    }

    public function destroy(Industry $industry): RedirectResponse
    {
        DB::transaction(function () use ($industry): void {
            $industry->pageContent?->delete();
            $industry->delete();
        });

        return to_route('backend.industries.index');
    }
}
