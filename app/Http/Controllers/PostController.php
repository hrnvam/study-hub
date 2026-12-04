<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with(['user', 'category', 'tags'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->latest('id')
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        $likedByMe = ['likes as liked_by_me' => fn ($query) => $query->where('user_id', auth()->id())];

        $post->load([
            'user',
            'category',
            'tags',
            'comments' => fn ($query) => $query->with('user')->withCount('likes')->withExists($likedByMe)->latest(),
        ])
            ->loadCount('likes')
            ->loadExists($likedByMe);

        $post->comments->each->setRelation('post', $post);

        return view('posts.show', compact('post'));
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('posts.create', $this->formOptions());
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $data = $request->safe()->only(['title', 'content', 'category_id']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('posts', 'public');
        }

        $post = $request->user()->posts()->create($data);
        $post->tags()->sync($request->validated('tags', []));

        return redirect()->route('posts.show', $post)->with('status', 'Lesson published.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', ['post' => $post->load('tags'), ...$this->formOptions()]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->safe()->only(['title', 'content', 'category_id']);

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            $this->deleteImage($post);
            $data['image_path'] = $request->hasFile('image')
                ? $request->file('image')->store('posts', 'public')
                : null;
        }

        $post->update($data);
        $post->tags()->sync($request->validated('tags', []));

        return redirect()->route('posts.show', $post)->with('status', 'Lesson updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $this->deleteImage($post);
        $post->delete();

        return redirect()->route('posts.index')->with('status', 'Lesson deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ];
    }

    private function deleteImage(Post $post): void
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
    }
}
