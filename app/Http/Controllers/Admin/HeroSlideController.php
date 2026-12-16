<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $slides = HeroSlide::query()
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', compact('slides', 'search'));
    }

    public function create(): View
    {
        return view('admin.hero-slides.create', ['slide' => new HeroSlide(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = $this->storeMedia($request->file('image'), 'hero-slides');
        unset($data['image']);
        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', ['slide' => $heroSlide]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $this->deleteMedia($heroSlide->image_path);
            $data['image_path'] = $this->storeMedia($request->file('image'), 'hero-slides');
        }
        unset($data['image']);
        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deleteMedia($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide berhasil dihapus.');
    }
}
