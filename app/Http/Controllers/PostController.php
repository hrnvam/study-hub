<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        // Eager loading (with) прибирає проблему N+1 запитів у списку
        $posts = Post::with(['user', 'category', 'tags'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->latest('id') // у сідерах дати однакові, id дає стабільний порядок між сторінками
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        $post->load(['user', 'category', 'tags', 'comments' => fn ($query) => $query->with('user')->latest()])
            ->loadCount('likes');

        return view('posts.show', compact('post'));
    }
}
