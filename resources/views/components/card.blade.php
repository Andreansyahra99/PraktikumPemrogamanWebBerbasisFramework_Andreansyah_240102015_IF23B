<div class="card h-100">

    @isset($title)
    <div class="card-header fw-semibold" style="border-bottom: 2px solid var(--accent);">
        {{ $title }}
    </div>
    @endisset

    <div class="card-body">
        @isset($body)
            <p class="card-text text-muted mb-0">{{ $body }}</p>
        @else
            {{ $slot }}
        @endisset
    </div>

    @isset($footer)
    <div class="card-footer bg-transparent text-muted small">
        {{ $footer }}
    </div>
    @endisset

</div>
