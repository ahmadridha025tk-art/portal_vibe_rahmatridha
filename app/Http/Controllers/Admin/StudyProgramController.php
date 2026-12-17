<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = StudyProgram::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('name', "%{$search}%")
                        ->orWhereLike('level', "%{$search}%");
                });
            })
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.study-programs.index', ['items' => $items, 'search' => $search]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create', ['item' => new StudyProgram(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) $data['image_path'] = $this->storeMedia($request->file('image'), 'study-programs');
        unset($data['image'], $data['remove_image']);
        StudyProgram::create($data);
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil disimpan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', ['item' => $studyProgram]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->boolean('remove_image') && $studyProgram->image_path) { $this->deleteMedia($studyProgram->image_path); $data['image_path'] = null; }
        if ($request->hasFile('image')) { $this->deleteMedia($studyProgram->image_path); $data['image_path'] = $this->storeMedia($request->file('image'), 'study-programs'); }
        unset($data['image'], $data['remove_image']);
        $studyProgram->update($data);
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteMedia($studyProgram->image_path);
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
