<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Models\Testimonial;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = Testimonial::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%")->orWhereLike('content', "%{$search}%"))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.testimonials.index', ['items' => $items, 'search' => $search]);
    }

    public function create(): View
    {
        return view('admin.testimonials.create', ['item' => new Testimonial(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('photo')) $data['photo_path'] = $this->storeMedia($request->file('photo'), 'testimonials');
        unset($data['photo'], $data['remove_photo']);
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil disimpan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', ['item' => $testimonial]);
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        if ($request->boolean('remove_photo') && $testimonial->photo_path) { $this->deleteMedia($testimonial->photo_path); $data['photo_path'] = null; }
        if ($request->hasFile('photo')) { $this->deleteMedia($testimonial->photo_path); $data['photo_path'] = $this->storeMedia($request->file('photo'), 'testimonials'); }
        unset($data['photo'], $data['remove_photo']);
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->deleteMedia($testimonial->photo_path);
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }
}
