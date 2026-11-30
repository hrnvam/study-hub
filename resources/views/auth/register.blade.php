@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto max-w-md rounded-lg bg-white p-6 shadow">
        <h1 class="mb-6 text-2xl font-bold">Create an account</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
            @csrf

            @foreach ([
                ['name', 'Name', 'text', 'name'],
                ['email', 'Email', 'email', 'email'],
                ['password', 'Password', 'password', 'new-password'],
                ['password_confirmation', 'Confirm password', 'password', 'new-password'],
            ] as [$field, $label, $type, $autocomplete])
                <div>
                    <label for="{{ $field }}" class="mb-1 block font-medium">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" required autocomplete="{{ $autocomplete }}"
                           @if ($type !== 'password') value="{{ old($field) }}" @endif
                           class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)
                        <p id="{{ $field }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit" class="w-full rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Register</button>
        </form>

        <p class="mt-4 text-sm text-slate-600">
            Already registered? <a href="{{ route('login') }}" class="text-indigo-700 underline">Log in</a>
        </p>
    </div>
@endsection
