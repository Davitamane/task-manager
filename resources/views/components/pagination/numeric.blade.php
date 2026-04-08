@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center gap-3">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-[18px] leading-none text-[#7a8390]">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="inline-flex h-10 min-w-10 items-center justify-center rounded-[10px] bg-[#e8edf3] px-3 text-[18px] font-medium leading-none text-[#3b82f6]"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="inline-flex h-10 min-w-10 items-center justify-center px-3 text-[18px] leading-none text-[#6b7280] transition hover:text-[#3b82f6]"
                            aria-label="Go to page {{ $page }}"
                        >
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </nav>
@endif
