@if ($paginator->hasPages())
<style>
    .active>.page-link, .page-link.active{
        background-color: var(--main-color-one) !important;
        box-shadow: var(--shadow-md) !important;
        border: none;
        padding: 5px 15px;
    }
</style>
<div class="my-paginate mt-5">
   <nav aria-label="Page navigation example">
        <ul class="pagination flex-wrap justify-content-center">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                  <li class="page-item disabled">
                    <span class="page-link rounded-2">قبلی</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-2" href="{{ $paginator->previousPageUrl() }}">قبلی</a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)

                {{-- سه نقطه --}}
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link rounded-2">{{ $element }}</span>
                    </li>
                @endif

                {{-- شماره صفحات --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link rounded-2">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link rounded-2" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded-2" href="{{ $paginator->nextPageUrl() }}">بعدی</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link rounded-2">بعدی</span>
                </li>
            @endif

        </ul>
    </nav>
</div>
@endif
