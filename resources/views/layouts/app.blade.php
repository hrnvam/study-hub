<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @fonts
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name', 'StudyHub') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:shadow">
        Skip to main content
    </a>

    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3" aria-label="Main">
            <a href="{{ route('posts.index') }}" class="text-xl font-bold text-indigo-700">StudyHub</a>

            <ul class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                <li>
                    <a href="{{ route('posts.index') }}"
                       class="hover:text-indigo-700 @if (request()->routeIs('posts.*')) font-semibold text-indigo-700 @endif"
                       @if (request()->routeIs('posts.*')) aria-current="page" @endif>Lessons</a>
                </li>
                <li>
                    <a href="{{ route('dictionary.show') }}"
                       class="hover:text-indigo-700 @if (request()->routeIs('dictionary.*')) font-semibold text-indigo-700 @endif"
                       @if (request()->routeIs('dictionary.*')) aria-current="page" @endif>Dictionary</a>
                </li>
                @auth
                    @php($unread = auth()->user()->unreadNotifications()->count())
                    <li>
                        <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-1 hover:text-indigo-700">
                            Notifications
                            @if ($unread > 0)
                                <span class="rounded-full bg-pink-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $unread }}<span class="sr-only"> unread</span></span>
                            @endif
                        </a>
                    </li>
                    <li class="text-slate-600">
                        <a href="{{ route('users.show', auth()->user()) }}" class="hover:text-indigo-700">{{ auth()->user()->name }}</a>
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-xs">{{ auth()->user()->role?->name }}</span>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded border border-slate-300 px-3 py-1 hover:bg-slate-100">Log out</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-indigo-700">Log in</a></li>
                    <li><a href="{{ route('register') }}" class="rounded bg-indigo-700 px-3 py-1 text-white hover:bg-indigo-800">Register</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main id="main" tabindex="-1" class="mx-auto max-w-4xl px-4 py-8 focus:outline-none">
        @if (session('status'))
            <div role="status" class="mb-6 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
