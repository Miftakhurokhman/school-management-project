@if ($paginator->hasPages())
    <nav aria-label="Page navigation example">
        {{-- Tambahkan class pagination-secondary di sini --}}
        <ul class="pagination pagination-secondary mb-0">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" aria-label="Previous">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <button type="button" class="page-link" wire:click="previousPage" aria-label="Previous">&laquo;</button>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        {{-- Class 'active' akan dihandle oleh CSS di bawah --}}
                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                            <button type="button" class="page-link" wire:click="gotoPage({{ $page }})">
                                {{ $page }}
                            </button>
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <button type="button" class="page-link" wire:click="nextPage" aria-label="Next">&raquo;</button>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link" aria-label="Next">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif