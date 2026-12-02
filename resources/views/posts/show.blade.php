@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <p class="mb-4"><a href="{{ route('posts.index') }}" class="text-indigo-700 underline">&larr; All lessons</a></p>

    <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>

        <p class="mt-2 text-sm text-slate-600">
            by <span class="font-medium text-slate-800">{{ $post->user->name }}</span>
            @if ($post->category)
                in <span class="font-medium text-slate-800">{{ $post->category->name }}</span>
            @endif
            · <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('j M Y') }}</time>
            · {{ $post->likes_count }} {{ Str::plural('like', $post->likes_count) }}
        </p>

        @if ($post->tags->isNotEmpty())
            <ul class="mt-3 flex flex-wrap gap-2 text-sm" aria-label="Tags">
                @foreach ($post->tags as $tag)
                    <li class="rounded-full bg-indigo-50 px-2 py-0.5 text-indigo-800">#{{ $tag->name }}</li>
                @endforeach
            </ul>
        @endif

        @if ($post->image_path)
            <img src="{{ Storage::url($post->image_path) }}" alt="Illustration for {{ $post->title }}"
                 class="mt-6 max-h-96 w-full rounded object-cover">
        @endif

        <div class="mt-6 whitespace-pre-line leading-relaxed text-slate-800">{{ $post->content }}</div>

        @canany(['update', 'delete'], $post)
            <div class="mt-6 flex gap-3 border-t border-slate-200 pt-4">
                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}" class="rounded border border-slate-300 px-4 py-2 hover:bg-slate-100">Edit</a>
                @endcan
                @can('delete', $post)
                    <form method="POST" action="{{ route('posts.destroy', $post) }}"
                          onsubmit="return confirm('Delete this lesson and all its comments?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded border border-red-300 px-4 py-2 text-red-700 hover:bg-red-50">Delete</button>
                    </form>
                @endcan
            </div>
        @endcanany
    </article>

    <section class="mt-8" aria-labelledby="comments-heading">
        <h2 id="comments-heading" class="mb-4 text-2xl font-semibold">
            Comments ({{ $post->comments->count() }})
        </h2>

        @forelse ($post->comments as $comment)
            <article class="mb-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-600">
                    <span class="font-medium text-slate-800">{{ $comment->user->name }}</span>
                    · <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                </p>
                <p class="mt-1 text-slate-800">{{ $comment->content }}</p>
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-2"
                          onsubmit="return confirm('Delete this comment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-700 underline hover:text-red-900">
                            Delete<span class="sr-only"> comment by {{ $comment->user->name }}</span>
                        </button>
                    </form>
                @endcan
            </article>
        @empty
            <p class="text-slate-600">No comments yet.</p>
        @endforelse
    </section>
@endsection
