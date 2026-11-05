<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveUrlRedirectRequest;
use App\Models\UrlRedirect;
use App\Services\UrlRedirectResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UrlRedirectController extends Controller
{
    public function index(Request $request, UrlRedirectResolver $resolver): Response
    {
        $search = substr($request->string('search')->toString(), 0, 200);
        $active = $resolver->active();
        $redirects = UrlRedirect::query()->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
            ->where('source_path', 'like', '%'.$search.'%')->orWhere('destination', 'like', '%'.$search.'%')))
            ->latest('id')->paginate(20)->withQueryString();
        $redirects->through(function (UrlRedirect $redirect) use ($resolver, $active): array {
            return [...$redirect->toArray(), 'has_chain' => isset($active[$resolver->localPath($redirect->destination) ?? ''])];
        });

        return Inertia::render('Backend/UrlRedirect/Index', ['redirects' => $redirects, 'search' => $search]);
    }

    public function store(SaveUrlRedirectRequest $request): RedirectResponse
    {
        UrlRedirect::create($request->validated());

        return to_route('backend.url-redirects.index');
    }

    public function update(SaveUrlRedirectRequest $request, UrlRedirect $urlRedirect): RedirectResponse
    {
        $urlRedirect->update($request->validated());

        return to_route('backend.url-redirects.index');
    }

    public function destroy(UrlRedirect $urlRedirect): RedirectResponse
    {
        $urlRedirect->delete();

        return to_route('backend.url-redirects.index');
    }
}
