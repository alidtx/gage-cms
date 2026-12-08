<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveServiceRequest;
use App\Models\Entity;
use App\Models\PageContent;
use App\Models\Service;
use App\Services\ServiceManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255']]);
        $search = trim($filters['search'] ?? '');
        $query = Service::with(['entity', 'media', 'pageContent']);
        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            });
        }

        return Inertia::render('Backend/Service/Index', [
            'filters' => ['search' => $search],
            'services' => $query->latest('id')->paginate(12)->withQueryString()->through(fn (Service $service) => [
                ...$service->only(['id', 'is_active', 'title', 'slug', 'page_content_id', 'description', 'link', 'entity_id', 'icon']),
                'page_content_id' => $service->pageContent?->id,
                'detail_url' => $service->detailPath(),
                'page_active' => (bool) $service->pageContent?->is_active,
                'entity' => $service->entity?->only(['id', 'name']),
                'icon_url' => $service->media?->name === 'Service SVG Icon' ? route('backend.services.image', $service, false).'?v='.$service->media_id : null,
            ]),
            'pages' => PageContent::orderBy('name')->get(['id', 'name', 'page']),
            'entities' => Entity::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(SaveServiceRequest $request, ServiceManager $manager): RedirectResponse
    {
        $manager->save(new Service, $request->validated());

        return to_route('backend.services.index');
    }

    public function update(SaveServiceRequest $request, Service $service, ServiceManager $manager): RedirectResponse
    {
        $manager->save($service, $request->validated());

        return to_route('backend.services.index');
    }

    public function destroy(Service $service, ServiceManager $manager): RedirectResponse
    {
        $manager->delete($service);

        return to_route('backend.services.index');
    }

    public function image(Service $service): StreamedResponse
    {
        $media = $service->media;
        abort_unless($media && Storage::exists($media->src), 404);

        return Storage::response($media->src, null, ['Cache-Control' => 'no-store, private', 'Content-Type' => $media->name === 'Service SVG Icon' ? 'image/svg+xml' : Storage::mimeType($media->src), 'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "default-src 'none'; sandbox"]);
    }
}
