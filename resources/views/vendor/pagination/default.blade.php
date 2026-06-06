@if ($paginator->hasPages())
    <div class="pagination-wrapper">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-link disabled">
                <i class="bi bi-chevron-left"></i> Precedent
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-link pagination-main">
                <i class="bi bi-chevron-left"></i> Precedent
            </a>
        @endif

        {{-- Pagination Elements --}}
        <div class="pagination-numbers">
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="pagination-dots">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-link active">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="pagination-link">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-link pagination-main">
                Suivant <i class="bi bi-chevron-right"></i>
            </a>
        @else
            <span class="pagination-link disabled">
                Suivant <i class="bi bi-chevron-right"></i>
            </span>
        @endif
    </div>

    @unless(($hideInfo ?? false) === true)
        {{-- Results Info --}}
        <div class="pagination-info">
            Affichage de <strong>{{ $paginator->firstItem() }}</strong> a <strong>{{ $paginator->lastItem() }}</strong> sur <strong>{{ $paginator->total() }}</strong> resultats
        </div>
    @endunless
@endif

<style>
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.45rem;
        padding: 1.25rem 0;
        flex-wrap: wrap;
    }

    .pagination-numbers {
        display: flex;
        gap: 0.35rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination-link,
    .pagination-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        min-height: 30px;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 500;
        line-height: 1;
    }

    .pagination-link {
        color: #0A0F1E;
        text-decoration: none;
        background: #F9F5EE;
        border: 1px solid #E2D9CC;
        transition: all 0.2s;
    }

    .pagination-link i {
        font-size: 0.68rem;
        line-height: 1;
    }

    .pagination-main,
    .pagination-link.active {
        background: #C9A84C;
        border-color: #C9A84C;
    }

    .pagination-link.active {
        font-weight: 700;
    }

    .pagination-link.disabled,
    .pagination-dots {
        color: #8492A6;
        background: #F9F5EE;
        border: 1px solid #E2D9CC;
    }

    .pagination-link:hover {
        background: #b8922e;
        border-color: #b8922e;
        color: #0A0F1E;
        transform: translateY(-1px);
    }

    .pagination-link.disabled:hover {
        color: #8492A6;
        background: #F9F5EE;
        border-color: #E2D9CC;
        transform: none;
    }

    .pagination-info {
        text-align: center;
        color: #8492A6;
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }

    .pagination-info strong {
        color: #1a1a2e;
    }
</style>
