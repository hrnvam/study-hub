@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <p class="mb-4"><a href="{{ route('posts.index') }}" class="text-indigo-700 underline">&larr; All lessons</a></p>

    <article id="lesson" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>

        <p class="mt-2 text-sm text-slate-600">
            by <a href="{{ route('users.show', $post->user) }}" class="font-medium text-indigo-700 underline">{{ $post->user->name }}</a>
            @if ($post->category)
                in <span class="font-medium text-slate-800">{{ $post->category->name }}</span>
            @endif
            · <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('j M Y') }}</time>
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

        <form method="GET" action="{{ route('dictionary.show') }}" class="mt-6 flex flex-wrap items-end gap-2 rounded bg-slate-50 p-3">
            <div class="min-w-0 flex-1">
                <label for="lookup-word" class="mb-1 block text-sm font-medium">New word in this lesson?</label>
                <input id="lookup-word" name="word" type="search" maxlength="50" placeholder="e.g. deduction"
                       class="w-full rounded border border-slate-300 px-3 py-1.5 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>
            <button type="submit" class="rounded border border-indigo-300 px-3 py-1.5 text-indigo-800 hover:bg-indigo-50">Look it up</button>
        </form>

        <div class="mt-4">
            @include('likes._button', [
                'action' => route('posts.like', $post),
                'liked' => (bool) $post->liked_by_me,
                'count' => $post->likes_count,
                'label' => 'this lesson',
            ])
        </div>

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
            Comments (<span id="comment-count">{{ $post->comments->count() }}</span>)
        </h2>

        @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" data-ajax-comment novalidate
                  class="mb-6 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                @csrf
                <label for="comment-content" class="mb-1 block font-medium">Add a comment</label>
                <textarea id="comment-content" name="content" rows="3" required maxlength="1000"
                          class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                          aria-describedby="comment-content-error"
                          @error('content') aria-invalid="true" @enderror>{{ old('content') }}</textarea>
                <p id="comment-content-error" class="mt-1 text-sm text-red-700" data-error-for="content">@error('content'){{ $message }}@enderror</p>
                <button type="submit" class="mt-2 rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800 disabled:opacity-60">
                    Post comment
                </button>
            </form>
        @else
            <p class="mb-6 text-slate-600">
                <a href="{{ route('login') }}" class="text-indigo-700 underline">Log in</a> to join the discussion.
            </p>
        @endauth

        <p id="comment-status" class="sr-only" role="status" aria-live="polite"></p>

        <div id="comment-list">
            @foreach ($post->comments as $comment)
                @include('comments._comment')
            @endforeach
        </div>

        <p id="no-comments" class="text-slate-600 @if ($post->comments->isNotEmpty()) hidden @endif">No comments yet.</p>
    </section>
@endsection
