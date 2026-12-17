<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiteLinkRequest;
use App\Http\Requests\Admin\UpdateSiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = SiteLink::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('label', "%{$search}%")
                        ->orWhereLike('url', "%{$search}%");
                });
            })
            ->orderBy('sort_order')->orderBy('label')
            ->paginate(10)->withQueryString();

        return view('admin.site-links.index', ['items' => $items, 'search' => $search]);
    }

    public function create(): View
    {
        return view('admin.site-links.create', ['item' => new SiteLink(['is_active' => true, 'sort_order' => 0, 'group' => SiteLink::GROUP_SISTEM_INFORMASI])]);
    }

    public function store(StoreSiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        SiteLink::create($data);
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil disimpan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.edit', ['item' => $siteLink]);
    }

    public function update(UpdateSiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $siteLink->update($data);
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }
}
