<div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-start gap-2 mb-3"
     role="alert">

    {{-- Ikon sesuai tipe --}}
    <span class="flex-shrink-0" style="font-size:1.1rem;">
        @if ($type === 'success') ✅
        @elseif ($type === 'danger')  ❌
        @elseif ($type === 'warning') ⚠️
        @else 💡
        @endif
    </span>

    <span>{{ $message }}</span>

    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
