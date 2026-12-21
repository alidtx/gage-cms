<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveDivisionRequest;
use App\Models\Division;
use App\Models\ProgrammeGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class DivisionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Backend/Program/Catalogue', ['kind' => 'divisions', 'records' => Division::with('group:id,name')->withCount('programmes')->orderBy('sort_order')->orderBy('id')->paginate(15), 'options' => ProgrammeGroup::orderBy('sort_order')->orderBy('name')->get(['id', 'name'])]);
    }

    public function store(SaveDivisionRequest $request): RedirectResponse
    {
        $this->save($request, new Division);

        return to_route('backend.divisions.index');
    }

    public function update(SaveDivisionRequest $request, Division $division): RedirectResponse
    {
        $this->save($request, $division);

        return to_route('backend.divisions.index');
    }

    private function save(SaveDivisionRequest $request, Division $division): void
    {
        $division->fill($request->safe()->except('images'));
        $old = array_column($division->images ?? [], 'url');
        $uploads = [];
        try {
            if ($request->has('images')) {
                $images = [];
                foreach ($request->validated('images') as $slide) {
                    $url = $slide['url'] ?? null;
                    if (isset($slide['file'])) {
                        $path = $slide['file']->store('divisions', 'public');
                        if (! $path) {
                            throw ValidationException::withMessages(['images' => 'Unable to store division image.']);
                        }
                        $uploads[] = $path;
                        $url = '/storage/'.$path;
                    }
                    $images[] = ['url' => $url, 'alt' => $slide['alt'] ?? ''];
                }
                $division->images = $images;
            }
            $division->saveOrFail();
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($uploads);
            throw $error;
        }
        $this->removeImages(array_diff($old, array_column($division->images ?? [], 'url')));
    }

    /** @param array<int,string> $urls */
    private function removeImages(array $urls): void
    {
        foreach ($urls as $url) {
            if (preg_match('~^/storage/divisions/[a-zA-Z0-9]+\.[a-z]+$~D', $url)) {
                Storage::disk('public')->delete(substr($url, 9));
            }
        }
    }

    public function destroy(Division $division): RedirectResponse
    {
        if ($division->programmes()->exists()) {
            throw ValidationException::withMessages(['delete' => 'Remove or reassign its programmes first.']);
        }
        $division->delete();
        $this->removeImages(array_column($division->images ?? [], 'url'));

        return to_route('backend.divisions.index');
    }
}
