@extends('layouts.app')

@section('title', 'Edit comment')

@section('content')
    <p class="mb-4">
        <a href="{{ route('posts.show', $comment->post) }}" class="text-indigo-700 underline">&larr; Back to "{{ $comment->post->title }}"</a>
    </p>

    <h1 class="mb-6 text-3xl font-bold">Edit comment</h1>

    <form method="POST" action="{{ route('comments.update', $comment) }}" novalidate
          class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf
        @method('PUT')

        <label for="content" class="mb-1 block font-medium">Comment</label>
        <textarea id="content" name="content" rows="4" required maxlength="1000"
                  class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                  @error('content') aria-invalid="true" aria-describedby="content-error" @enderror>{{ old('content', $comment->content) }}</textarea>
        @error('content') <p id="content-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror

        <div class="mt-4 flex gap-3">
            <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Save</button>
            <a href="{{ route('posts.show', $comment->post) }}" class="rounded border border-slate-300 px-4 py-2 hover:bg-slate-100">Cancel</a>
        </div>
    </form>
@endsection
