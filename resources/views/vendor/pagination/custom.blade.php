@if ($paginator->hasPages())
    <nav class="custom-pagination" role="navigation" aria-label="Navigasi Halaman">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="page-link-btn disabled" aria-disabled="true" title="Halaman Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
                <span class="btn-text">Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-link-btn" rel="prev" title="Halaman Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
                <span class="btn-text">Sebelumnya</span>
            </a>
        @endif

        {{-- Nomor Halaman --}}
        <div class="page-numbers-group">
            @foreach ($elements as $element)
                {{-- Separator Titik Tiga --}}
                @if (is_string($element))
                    <span class="page-link-btn dots" aria-disabled="true">{{ $element }}</span>
                @endif

                {{-- Daftar Link Angka --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-link-btn" rel="next" title="Halaman Berikutnya">
                <span class="btn-text">Berikutnya</span>
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            <span class="page-link-btn disabled" aria-disabled="true" title="Halaman Berikutnya">
                <span class="btn-text">Berikutnya</span>
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif
    </nav>
@endif
