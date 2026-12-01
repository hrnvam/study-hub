@extends('layouts.app')

@section('title', 'New lesson')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">New lesson</h1>

    {{-- enctype потрібен, щоб форма могла надіслати файл --}}
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" novalidate
          class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf
        @include('posts._form', ['post' => null])

        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Publish</button>
            <a href="{{ route('posts.index') }}" class="rounded border border-slate-300 px-4 py-2 hover:bg-slate-100">Cancel</a>
        </div>
    </form>
@endsection
