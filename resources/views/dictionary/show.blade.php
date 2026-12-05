@extends('layouts.app')

@section('title', $word ? 'Dictionary: '.$word : 'Dictionary')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Dictionary</h1>

    <form method="GET" action="{{ route('dictionary.show') }}" class="mb-8 flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <div class="min-w-0 flex-1">
            <label for="word" class="mb-1 block font-medium">English word</label>
            <input id="word" name="word" type="search" value="{{ old('word', $word) }}" maxlength="50" autocomplete="off"
                   class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                   @error('word') aria-invalid="true" aria-describedby="word-error" @enderror>
            @error('word') <p id="word-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Look up</button>
    </form>

    @if ($error)
        <p role="alert" class="rounded border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900">{{ $error }}</p>
    @elseif ($word && ! $entry)
        <p role="status" class="text-slate-700">No definition found for "{{ $word }}".</p>
    @elseif ($entry)
        <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="entry-word">
            <h2 id="entry-word" class="text-2xl font-bold">
                {{ $entry['word'] }}
                @if ($entry['phonetic'])
                    <span class="ml-2 text-lg font-normal text-slate-600">{{ $entry['phonetic'] }}</span>
                @endif
            </h2>

            @foreach ($entry['meanings'] as $meaning)
                <section class="mt-5">
                    <h3 class="font-semibold italic text-indigo-800">{{ $meaning['partOfSpeech'] }}</h3>
                    <ol class="mt-2 list-decimal space-y-2 pl-6">
                        @foreach ($meaning['definitions'] as $definition)
                            <li>
                                {{ $definition['definition'] }}
                                @if ($definition['example'])
                                    <p class="mt-1 text-slate-600">"{{ $definition['example'] }}"</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endforeach

            <p class="mt-6 text-sm text-slate-600">Source: Free Dictionary API (dictionaryapi.dev)</p>
        </article>
    @endif
@endsection
