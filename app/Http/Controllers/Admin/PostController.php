<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Support\HandlesMediaUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesMediaUpload;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $status = trim((string) $request->query('status', ''));

        $posts = Post::query()
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%")
                        ->orWhereLike('content', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'search' => $search,
            'type' => $type,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', ['post' => new Post()]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $data['slug'] ?: null;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeMedia($request->file('image'), 'posts');
        }

        if (($data['status'] ?? null) === Post::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        unset($data['image'], $data['remove_image']);
        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', ['post' => $post]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: null;

        if ($request->boolean('remove_image') && $post->image_path) {
            $this->deleteMedia($post->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteMedia($post->image_path);
            $data['image_path'] = $this->storeMedia($request->file('image'), 'posts');
        }

        if (($data['status'] ?? null) === Post::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $post->published_at ?? now();
        }

        unset($data['image'], $data['remove_image']);
        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteMedia($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil dihapus.');
    }
}
