@extends('layouts.app')

@section('title', 'Edit: '.$post->title)

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Edit lesson</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" novalidate
          class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf
        @method('PUT')
        @include('posts._form')

        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Save changes</button>
            <a href="{{ route('posts.show', $post) }}" class="rounded border border-slate-300 px-4 py-2 hover:bg-slate-100">Cancel</a>
        </div>
    </form>
@endsection
