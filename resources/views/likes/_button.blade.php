@php($count = $count ?? 0)
@auth
    <form method="POST" action="{{ $action }}" class="inline">
        @csrf
        <button type="submit" aria-pressed="{{ $liked ? 'true' : 'false' }}"
                class="inline-flex items-center gap-1 rounded-full border px-3 py-0.5 text-sm {{ $liked ? 'border-pink-300 bg-pink-50 text-pink-800' : 'border-slate-300 text-slate-700 hover:bg-slate-100' }}">
            <span aria-hidden="true">{{ $liked ? '♥' : '♡' }}</span>
            {{ $liked ? 'Liked' : 'Like' }}<span class="sr-only"> {{ $label }}</span>
            · {{ $count }}
        </button>
    </form>
@else
    <span class="text-sm text-slate-600">{{ $count }} {{ Str::plural('like', $count) }}</span>
@endauth
