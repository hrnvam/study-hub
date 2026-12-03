@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="user-name">
        <div class="flex flex-wrap items-center gap-3">
            <h1 id="user-name" class="text-3xl font-bold">{{ $user->name }}</h1>
            @if ($user->role)
                <span class="rounded bg-slate-100 px-2 py-0.5 text-sm">{{ $user->role->name }}</span>
            @endif
        </div>

        @if ($user->profile?->bio)
            <p class="mt-3 text-slate-700">{{ $user->profile->bio }}</p>
        @endif

        <p class="mt-3 text-sm text-slate-600">
            Joined {{ $user->created_at->format('F Y') }}
            · {{ $user->posts->count() }} {{ Str::plural('lesson', $user->posts->count()) }}
            · {{ $user->comments->count() }} {{ Str::plural('comment', $user->comments->count()) }}
        </p>
    </section>

    <section class="mt-8" aria-labelledby="lessons-heading">
        <h2 id="lessons-heading" class="mb-4 text-2xl font-semibold">Lessons</h2>

        @forelse ($user->posts as $post)
            <article class="mb-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-lg font-semibold">
                    <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-700 hover:underline">{{ $post->title }}</a>
                </h3>
                <p class="mt-1 text-sm text-slate-600">
                    @if ($post->category)
                        {{ $post->category->name }} ·
                    @endif
                    <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('j M Y') }}</time>
                    · {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
                    · {{ $post->likes_count }} {{ Str::plural('like', $post->likes_count) }}
                </p>
            </article>
        @empty
            <p class="text-slate-600">No lessons yet.</p>
        @endforelse
    </section>

    <section class="mt-8" aria-labelledby="user-comments-heading">
        <h2 id="user-comments-heading" class="mb-4 text-2xl font-semibold">Comments</h2>

        @forelse ($user->comments as $comment)
            <article class="mb-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-600">
                    On <a href="{{ route('posts.show', $comment->post).'#comment-'.$comment->id }}" class="font-medium text-indigo-700 underline">{{ $comment->post->title }}</a>
                    · <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                </p>
                <p class="mt-1 text-slate-800">{{ Str::limit($comment->content, 200) }}</p>
            </article>
        @empty
            <p class="text-slate-600">No comments yet.</p>
        @endforelse
    </section>
@endsection
