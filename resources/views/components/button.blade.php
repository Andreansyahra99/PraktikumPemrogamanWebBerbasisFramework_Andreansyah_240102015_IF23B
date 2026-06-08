@php
    // variant "accent" menggunakan CSS custom kita,
    // variant lain menggunakan class Bootstrap btn-{variant}
    $isAccent = $variant === 'accent';
    $class    = $isAccent ? 'btn btn-accent' : "btn btn-{$variant}";
@endphp

<a href="{{ $href }}" class="{{ $class }} rounded-pill px-4 py-2">
    {{ $label }}
</a>
