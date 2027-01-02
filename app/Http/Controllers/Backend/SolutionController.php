<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveSolutionRequest;
use App\Models\Solution;
use App\Services\SolutionContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SolutionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Backend/Solution/Index', [
            'solutions' => Solution::with('pageContent')->ordered()->get()->map(fn (Solution $solution) => [
                ...$solution->only(['id', 'title', 'slug', 'short_description', 'sort_order']),
                'is_active' => (bool) $solution->pageContent?->is_active,
                'page_content_id' => $solution->pageContent?->id,
                'image_url' => $solution->image_path ? Storage::disk('public')->url($solution->image_path) : null,
                'url' => $solution->detailPath(),
            ]),
        ]);
    }

    public function store(SaveSolutionRequest $request, SolutionContent $content): RedirectResponse
    {
        $solution = Solution::create($request->safe()->only(['title', 'slug', 'short_description', 'sort_order']));
        $content->createPage($solution);
        $this->save($request, $solution);

        return to_route('backend.solutions.index');
    }

    public function update(SaveSolutionRequest $request, Solution $solution, SolutionContent $content): RedirectResponse
    {
        $content->createPage($solution);
        $this->save($request, $solution);

        return to_route('backend.solutions.index');
    }

    private function save(SaveSolutionRequest $request, Solution $solution): void
    {
        $solution->fill($request->safe()->only(['title', 'slug', 'short_description', 'sort_order']));
        $oldImage = $solution->image_path;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->storeAs('solutions/'.$solution->id, Str::uuid().'.svg', 'public');
            if (! $path) {
                throw ValidationException::withMessages(['image' => 'The SVG icon could not be saved.']);
            }
            $solution->image_path = $path;
        } elseif ($request->boolean('remove_image')) {
            $solution->image_path = null;
        }
        $solution->save();
        $solution->pageContent->update(['is_active' => $request->boolean('is_active')]);
        if ($oldImage && $oldImage !== $solution->image_path) {
            Storage::disk('public')->delete($oldImage);
        }
    }

    public function page(Solution $solution, SolutionContent $content): RedirectResponse
    {
        return to_route('backend.pages.edit', $content->createPage($solution));
    }

    public function destroy(Solution $solution): RedirectResponse
    {
        $solution->delete();

        return to_route('backend.solutions.index');
    }
}
