@if ($paginator->hasPages())
    <nav class="mt-8 flex flex-wrap items-center justify-between gap-4" aria-label="Pagination">
        <p class="text-sm text-slate-600">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </p>

        <ul class="flex flex-wrap items-center gap-1 text-sm">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="block rounded border border-slate-200 px-3 py-1.5 text-slate-500">Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="block rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Previous</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="block px-2 py-1.5 text-slate-500">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <a href="{{ $url }}" aria-current="page" class="block rounded border border-indigo-700 bg-indigo-700 px-3 py-1.5 font-semibold text-white">
                                    <span class="sr-only">Page </span>{{ $page }}
                                </a>
                            @else
                                <a href="{{ $url }}" class="block rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">
                                    <span class="sr-only">Page </span>{{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="block rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Next</a>
                @else
                    <span class="block rounded border border-slate-200 px-3 py-1.5 text-slate-500">Next</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
