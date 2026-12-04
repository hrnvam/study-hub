@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Notifications</h1>
        @if (auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.read') }}">
                @csrf
                <button type="submit" class="rounded border border-slate-300 px-4 py-2 hover:bg-slate-100">Mark all as read</button>
            </form>
        @endif
    </div>

    @forelse ($notifications as $notification)
        <article class="mb-3 rounded-lg p-4 shadow-sm ring-1 {{ $notification->read_at ? 'bg-white ring-slate-200' : 'bg-indigo-50 ring-indigo-200' }}">
            <p class="text-slate-800">
                @unless ($notification->read_at)
                    <span class="mr-1 rounded bg-indigo-700 px-1.5 py-0.5 text-xs font-semibold text-white">New</span>
                @endunless
                <a href="{{ $notification->data['url'] }}" class="underline hover:text-indigo-700">{{ $notification->data['message'] }}</a>
            </p>
            <p class="mt-1 text-sm text-slate-600">
                <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
            </p>
        </article>
    @empty
        <p class="text-slate-600">No notifications yet.</p>
    @endforelse

    <nav class="mt-8" aria-label="Pagination">
        {{ $notifications->links() }}
    </nav>
@endsection
