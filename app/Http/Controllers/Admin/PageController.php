<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesMediaUpload;

    public function index(): View
    {
        $pages = Page::query()->whereIn('key', [Page::KEY_SAMBUTAN, Page::KEY_VISI_MISI])->orderBy('id')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page): View
    {
        abort_unless(in_array($page->key, [Page::KEY_SAMBUTAN, Page::KEY_VISI_MISI], true), 404);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        if ($request->boolean('remove_image') && $page->image_path) {
            $this->deleteMedia($page->image_path);
            $data['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            $this->deleteMedia($page->image_path);
            $data['image_path'] = $this->storeMedia($request->file('image'), 'pages');
        }
        unset($data['image'], $data['remove_image']);
        $page->update($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }
}
