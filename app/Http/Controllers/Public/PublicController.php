<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(): View
    {
        $sambutan = Page::query()->where('key', Page::KEY_SAMBUTAN)->first();

        return view('home', [
            'slides' => HeroSlide::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'sambutan' => $sambutan,
            'announcements' => Post::query()->type(Post::TYPE_ANNOUNCEMENT)->published()->latest('published_at')->limit(4)->get(),
            'posts' => Post::query()->type(Post::TYPE_NEWS)->published()->latest('published_at')->limit(3)->get(),
            'studyPrograms' => StudyProgram::query()->active()->orderBy('sort_order')->orderBy('name')->limit(4)->get(),
            'facilities' => Facility::query()->active()->orderBy('sort_order')->orderBy('name')->limit(4)->get(),
            'achievements' => Achievement::query()->active()->with('studyProgram')->latest('year')->latest('id')->limit(3)->get(),
            'testimonials' => Testimonial::query()->active()->orderBy('sort_order')->orderBy('id')->get(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function profile(): View
    {
        return view('profil', [
            'sambutan' => Page::query()->where('key', Page::KEY_SAMBUTAN)->first(),
            'visiMisi' => Page::query()->where('key', Page::KEY_VISI_MISI)->first(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('program-studi', [
            'programs' => StudyProgram::query()->active()->orderBy('sort_order')->orderBy('name')->get(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function facilities(): View
    {
        return view('fasilitas', [
            'facilities' => Facility::query()->active()->orderBy('sort_order')->orderBy('name')->get(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function achievements(Request $request): View
    {
        $year = $request->query('tahun');
        $level = $request->query('tingkat');
        $type = $request->query('jenis');

        $achievements = Achievement::query()
            ->active()
            ->with('studyProgram')
            ->when($year !== null && $year !== '', fn ($q) => $q->where('year', (int) $year))
            ->when($level !== null && $level !== '', fn ($q) => $q->where('level', $level))
            ->when($type !== null && $type !== '', fn ($q) => $q->where('type', $type))
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('prestasi', [
            'achievements' => $achievements,
            'years' => Achievement::query()->active()->select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'levels' => Achievement::query()->active()->whereNotNull('level')->where('level', '!=', '')->select('level')->distinct()->orderBy('level')->pluck('level'),
            'selectedYear' => $year,
            'selectedLevel' => $level,
            'selectedType' => $type,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $posts = Post::query()
            ->type(Post::TYPE_NEWS)
            ->published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%")
                        ->orWhereLike('content', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $announcements = Post::query()
            ->type(Post::TYPE_ANNOUNCEMENT)
            ->published()
            ->latest('published_at')
            ->limit(5)
            ->get();

        return view('berita.index', [
            'posts' => $posts,
            'announcements' => $announcements,
            'search' => $search,
            'category' => $category,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function newsShow(Post $post): View
    {
        abort_unless($post->status === Post::STATUS_PUBLISHED && $post->published_at && $post->published_at->lte(now()), 404);

        $related = Post::query()
            ->type($post->type)
            ->published()
            ->whereKeyNot($post->getKey())
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('berita.show', [
            'post' => $post,
            'related' => $related,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    private function siteLinks()
    {
        return SiteLink::query()->active()->orderBy('sort_order')->orderBy('label')->get();
    }
}
