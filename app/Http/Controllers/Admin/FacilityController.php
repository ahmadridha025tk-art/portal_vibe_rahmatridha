<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = Facility::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.facilities.index', ['items' => $items, 'search' => $search]);
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['item' => new Facility(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) $data['image_path'] = $this->storeMedia($request->file('image'), 'facilities');
        unset($data['image'], $data['remove_image']);
        Facility::create($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil disimpan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', ['item' => $facility]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->boolean('remove_image') && $facility->image_path) { $this->deleteMedia($facility->image_path); $data['image_path'] = null; }
        if ($request->hasFile('image')) { $this->deleteMedia($facility->image_path); $data['image_path'] = $this->storeMedia($request->file('image'), 'facilities'); }
        unset($data['image'], $data['remove_image']);
        $facility->update($data);
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteMedia($facility->image_path);
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
