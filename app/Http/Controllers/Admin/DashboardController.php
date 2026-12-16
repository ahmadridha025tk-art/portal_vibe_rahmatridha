<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Berita & Pengumuman', 'value' => Post::query()->count(), 'icon' => 'newspaper', 'route' => 'admin.posts.index'],
                ['label' => 'Program Studi', 'value' => StudyProgram::query()->count(), 'icon' => 'school', 'route' => 'admin.study-programs.index'],
                ['label' => 'Fasilitas', 'value' => Facility::query()->count(), 'icon' => 'apartment', 'route' => 'admin.facilities.index'],
                ['label' => 'Prestasi & Karya', 'value' => Achievement::query()->count(), 'icon' => 'emoji_events', 'route' => 'admin.achievements.index'],
                ['label' => 'Testimoni', 'value' => Testimonial::query()->count(), 'icon' => 'format_quote', 'route' => 'admin.testimonials.index'],
                ['label' => 'Tautan', 'value' => SiteLink::query()->count(), 'icon' => 'link', 'route' => 'admin.site-links.index'],
                ['label' => 'Pengguna', 'value' => User::query()->count(), 'icon' => 'group', 'route' => 'admin.users.index'],
            ],
            'recentPosts' => Post::query()->latest('created_at')->limit(5)->get(),
        ]);
    }
}
