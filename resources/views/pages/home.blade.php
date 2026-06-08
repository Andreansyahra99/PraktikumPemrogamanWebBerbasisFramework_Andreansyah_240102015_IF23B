@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<div class="rounded-4 p-5 mb-5 text-white position-relative overflow-hidden"
     style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #7f1d1d 100%);">
    <div class="row align-items-center">
        <div class="col-md-8">
            <x-badge color="danger" text="Laravel 13 · 2025/2026" />
            <h1 class="display-4 fw-bold mt-3 mb-3">
                Halo, Selamat Datang! 👋
            </h1>
            <p class="fs-5 text-white-50 mb-4">
                Ini adalah website portfolio yang dibangun menggunakan
                <strong class="text-white">Laravel 13</strong>
                dan <strong class="text-white">Blade Template Engine</strong>.
                Hasil dari Challenge Bab 2 Modul Praktikum.
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <x-button href="{{ route('portofolio') }}" variant="accent"       label="Lihat Portofolio →" />
                <x-button href="{{ route('kontak') }}"     variant="outline-light" label="Hubungi Saya" />
            </div>
        </div>
        <div class="col-md-4 text-center d-none d-md-block">
            <div style="font-size:7rem;opacity:0.12;position:absolute;right:2rem;top:1rem;">⬡</div>
            <div style="font-size:5rem;">🧑‍💻</div>
        </div>
    </div>
</div>

<div class="mb-5">
    <h2 class="section-title fw-bold">Fitur Unggulan Laravel 13</h2>
    <p class="text-muted mb-4">Tiga alasan utama mengapa Laravel menjadi pilihan framework PHP terpopuler.</p>

    <div class="row g-4">
        @foreach ($fitur as $item)
        <div class="col-md-4">
            <div class="card h-100 text-center p-2">
                <div class="card-body">
                    {{-- Ikon besar --}}
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:70px;height:70px;background:rgba(227,52,47,0.1);font-size:2rem;">
                        {{ $item['icon'] }}
                    </div>
                    <h5 class="fw-bold card-title">{{ $item['judul'] }}</h5>
                    <p class="card-text text-muted">{{ $item['desk'] }}</p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        Pelajari →
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('styles')
<style>
    .card-footer a:hover {
        background-color: var(--accent);
        border-color: var(--accent);
        color: white;
    }
</style>
@endpush
