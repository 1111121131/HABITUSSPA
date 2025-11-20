@if ($paginator->hasPages())
    <nav class="dashboard-pagination__nav" role="navigation" aria-label="Paginación">
        <div class="dashboard-pagination__controls">
            @if ($paginator->onFirstPage())
                <span class="dashboard-pagination__btn is-disabled" aria-disabled="true">Anterior</span>
            @else
                <a class="dashboard-pagination__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
            @endif

            <ul class="dashboard-pagination__pages">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="dashboard-pagination__ellipsis" aria-hidden="true">{{ $element }}</li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li>
                                    <span class="dashboard-pagination__page is-active" aria-current="page">{{ $page }}</span>
                                </li>
                            @else
                                <li>
                                    <a class="dashboard-pagination__page" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </ul>

            @if ($paginator->hasMorePages())
                <a class="dashboard-pagination__btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
            @else
                <span class="dashboard-pagination__btn is-disabled" aria-disabled="true">Siguiente</span>
            @endif
        </div>

        <div class="dashboard-pagination__summary">
            @php
                $from = $paginator->firstItem();
                $to = $paginator->lastItem();
            @endphp
            <span>
                Mostrando
                <strong>{{ $from ?? 0 }}</strong>
                a
                <strong>{{ $to ?? $paginator->count() }}</strong>
                de
                <strong>{{ $paginator->total() }}</strong>
                resultados
            </span>
        </div>
    </nav>
@endif
