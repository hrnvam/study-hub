@extends('layouts.app')

@section('title', 'Lessons')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Lessons</h1>
        @can('create', App\Models\Post::class)
            <a href="{{ route('posts.create') }}" class="rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">New lesson</a>
        @endcan
    </div>

    @if ($posts->isEmpty())
        <p class="text-slate-600">No lessons yet.</p>
    @else
        <ul class="space-y-4">
            @foreach ($posts as $post)
                <li>
                    <article class="flex gap-4 rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                        @if ($post->image_path)
                            <img src="{{ Storage::url($post->image_path) }}" alt="" class="hidden h-24 w-32 shrink-0 rounded object-cover sm:block">
                        @endif
                        <div class="min-w-0 flex-1">
                        <h2 class="text-xl font-semibold">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-700 hover:underline">{{ $post->title }}</a>
                        </h2>

                        <p class="mt-1 text-sm text-slate-600">
                            by <a href="{{ route('users.show', $post->user) }}" class="font-medium text-indigo-700 underline">{{ $post->user->name }}</a>
                            @if ($post->category)
                                in <span class="font-medium text-slate-800">{{ $post->category->name }}</span>
                            @endif
                            · <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->diffForHumans() }}</time>
                        </p>

                        <p class="mt-3 text-slate-700">{{ Str::limit($post->content, 180) }}</p>

                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                            @foreach ($post->tags as $tag)
                                <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-indigo-800">#{{ $tag->name }}</span>
                            @endforeach
                            <span class="ml-auto text-slate-600">
                                {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
                                · {{ $post->likes_count }} {{ Str::plural('like', $post->likes_count) }}
                            </span>
                        </div>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>

        <nav class="mt-8" aria-label="Pagination">
            {{ $posts->links() }}
        </nav>
    @endif
@endsection
