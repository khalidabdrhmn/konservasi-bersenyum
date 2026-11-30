<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->with('tags')
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('frontend.posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $isPublished = $post->publication_status === 'published'
            || ($post->publication_status === null && $post->status === 'published');

        abort_unless($isPublished && $post->published_at?->isPast(), 404);

        return view('frontend.posts.show', compact('post'));
    }
}
