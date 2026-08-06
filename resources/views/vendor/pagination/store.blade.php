@if ($paginator->hasPages())

<ul class="pagination pagination-store">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())

        <li class="page-item disabled">
            <span class="page-link">
                <i class="bi bi-chevron-left"></i>
            </span>
        </li>

    @else

        <li class="page-item">
            <a
                class="page-link"
                href="{{ $paginator->previousPageUrl() }}"
            >
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

    @endif


    @foreach ($elements as $element)

        @if (is_string($element))

            <li class="page-item disabled">
                <span class="page-link">
                    {{ $element }}
                </span>
            </li>

        @endif

        @if (is_array($element))

            @foreach ($element as $page => $url)

                @if ($page == $paginator->currentPage())

                    <li class="page-item active">
                        <span class="page-link">

                            {{ $page }}

                        </span>
                    </li>

                @else

                    <li class="page-item">

                        <a
                            class="page-link"
                            href="{{ $url }}"
                        >
                            {{ $page }}
                        </a>

                    </li>

                @endif

            @endforeach

        @endif

    @endforeach


    {{-- Next --}}
    @if ($paginator->hasMorePages())

        <li class="page-item">

            <a
                class="page-link"
                href="{{ $paginator->nextPageUrl() }}"
            >
                <i class="bi bi-chevron-right"></i>
            </a>

        </li>

    @else

        <li class="page-item disabled">

            <span class="page-link">
                <i class="bi bi-chevron-right"></i>
            </span>

        </li>

    @endif

</ul>

@endif


<style>
    .pagination-store {
    gap: 10px;
    margin: 0;
}

.pagination-store .page-item {
    list-style: none;
}

.pagination-store .page-link {

    width: 44px;
    height: 44px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    border: none;

    background: #fff;

    color: #555;

    font-weight: 600;

    transition: .25s;

    box-shadow: 0 5px 15px rgba(0,0,0,.06);
}

.pagination-store .page-link:hover {

    background: linear-gradient(
        135deg,
        #a020f0,
        #00d4ff
    );

    color: white;

    transform: translateY(-2px);
}

.pagination-store .active .page-link {

    background: linear-gradient(
        135deg,
        #a020f0,
        #00d4ff
    );

    color: white;

    box-shadow:
        0 0 20px rgba(160,32,240,.35);
}

.pagination-store .disabled .page-link {

    opacity: .45;

    cursor: default;

    transform: none;
}
</style>
