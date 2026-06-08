<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        @foreach ($items as $item)
            @if ($item['url'] !== null)
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}"
                       class="text-decoration-none"
                       style="color: var(--accent);">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                {{-- Item aktif (halaman sekarang) --}}
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
