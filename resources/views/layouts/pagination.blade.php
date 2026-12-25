@if ($paginator->hasPages())
    <nav aria-label="Halaman">
        <ul class="cg-pages">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="cg-btn cg-btn-secondary cg-btn-sm" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="cg-btn cg-btn-secondary cg-btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-1" aria-hidden="true">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span class="cg-btn cg-btn-sm is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="cg-btn cg-btn-secondary cg-btn-sm" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a class="cg-btn cg-btn-secondary cg-btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
                @else
                    <span class="cg-btn cg-btn-secondary cg-btn-sm" aria-disabled="true">Berikutnya</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
