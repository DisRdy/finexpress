@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-4">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-100 rounded-lg cursor-default">
                    &laquo; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-xs font-semibold text-white bg-fin-navy rounded-lg hover:bg-fin-navy-dark transition-colors">
                    &laquo; Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 text-xs font-semibold text-white bg-fin-navy rounded-lg hover:bg-fin-navy-dark transition-colors">
                    Next &raquo;
                </a>
            @else
                <span class="px-4 py-2 text-xs font-semibold text-slate-400 bg-slate-100 rounded-lg cursor-default">
                    Next &raquo;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <p class="text-xs text-slate-500">
                Showing <span class="font-bold text-fin-navy">{{ $paginator->firstItem() }}</span>
                to <span class="font-bold text-fin-navy">{{ $paginator->lastItem() }}</span>
                of <span class="font-bold text-fin-navy">{{ $paginator->total() }}</span> results
            </p>

            <span class="relative z-0 inline-flex rounded-xl overflow-hidden shadow-sm border border-fin-navy/20">
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-2 text-xs font-semibold text-white/40 bg-fin-navy cursor-default">&lsaquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 text-xs font-semibold text-white bg-fin-navy hover:bg-fin-navy-dark transition-colors">&lsaquo;</a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-2 text-xs font-semibold text-white/70 bg-fin-navy border-l border-white/10">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="px-3.5 py-2 text-xs font-bold text-white bg-fin-red border-l border-white/10">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3.5 py-2 text-xs font-semibold text-white bg-fin-navy hover:bg-fin-navy-dark border-l border-white/10 transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 text-xs font-semibold text-white bg-fin-navy hover:bg-fin-navy-dark border-l border-white/10 transition-colors">&rsaquo;</a>
                @else
                    <span class="px-3 py-2 text-xs font-semibold text-white/40 bg-fin-navy border-l border-white/10 cursor-default">&rsaquo;</span>
                @endif
            </span>
        </div>
    </nav>
@endif
