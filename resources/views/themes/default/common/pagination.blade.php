@if ($paginator->hasPages())
<ul class="pagination justify-content-center">

{{-- Previous --}}
<li>
    <a href="{{ $paginator->previousPageUrl() ?? '#' }}"
       class="{{ $paginator->onFirstPage() ? 'disabled' : '' }}">
        <i class="icon-arrow-left"></i>
    </a>
</li>


{{-- Page Numbers --}}
@foreach ($elements as $element)

    @if (is_string($element))
        <li><a href="#">{{ $element }}</a></li>
    @endif

    @if (is_array($element))
        @foreach ($element as $page => $url)
            <li>
                <a class="{{ $page == $paginator->currentPage() ? 'current' : '' }}"
                   href="{{ $url }}">
                    {{ $page }}
                </a>
            </li>
        @endforeach
    @endif

@endforeach


{{-- Next --}}
<li>
    <a href="{{ $paginator->nextPageUrl() ?? '#' }}"
       class="{{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
        <i class="icon-arrow-right"></i>
    </a>
</li>

</ul>
@endif
