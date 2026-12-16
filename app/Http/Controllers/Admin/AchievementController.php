<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAchievementRequest;
use App\Http\Requests\Admin\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Models\StudyProgram;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $year = $request->query('year');
        $level = $request->query('level');

        $items = Achievement::query()
            ->with('studyProgram')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('student_name', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->when($year !== null && $year !== '', fn ($q) => $q->where('year', (int) $year))
            ->when($level !== null && $level !== '', fn ($q) => $q->where('level', $level))
            ->orderByDesc('year')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('admin.achievements.index', [
            'items' => $items,
            'search' => $search,
            'year' => $year,
            'level' => $level,
            'years' => Achievement::query()->select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'levels' => Achievement::query()->whereNotNull('level')->where('level','!=','')->select('level')->distinct()->orderBy('level')->pluck('level'),
        ]);
    }

    public function create(): View
    {
        return view('admin.achievements.create', [
            'item' => new Achievement(['is_active' => true, 'year' => now()->year, 'type' => Achievement::TYPE_PRESTASI]),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreAchievementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) $data['image_path'] = $this->storeMedia($request->file('image'), 'achievements');
        unset($data['image'], $data['remove_image']);
        Achievement::create($data);
        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi/karya berhasil disimpan.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.edit', [
            'item' => $achievement,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->boolean('remove_image') && $achievement->image_path) { $this->deleteMedia($achievement->image_path); $data['image_path'] = null; }
        if ($request->hasFile('image')) { $this->deleteMedia($achievement->image_path); $data['image_path'] = $this->storeMedia($request->file('image'), 'achievements'); }
        unset($data['image'], $data['remove_image']);
        $achievement->update($data);
        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi/karya berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->deleteMedia($achievement->image_path);
        $achievement->delete();
        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi/karya berhasil dihapus.');
    }
}
