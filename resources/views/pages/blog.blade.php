@extends('layouts.app')
@section('title', 'Blog')

@section('content')

<x-breadcrumb :items="[
    ['label' => 'Beranda', 'url' => route('home')],
    ['label' => 'Blog',    'url' => null],
]" />

<div class="mb-5">
    <h1 class="section-title fw-bold">Blog & Artikel</h1>
    <p class="text-muted">Kumpulan artikel seputar Laravel, PHP, dan pengembangan web modern.</p>
</div>

@php $featured = $artikel[0]; @endphp
<div class="card mb-5" style="border-left: 5px solid var(--accent);">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <x-badge color="danger" text="Terbaru" />
            <x-badge color="secondary" text="{{ $featured['kategori'] }}" />
        </div>
        <h3 class="fw-bold">{{ $featured['emoji'] }} {{ $featured['judul'] }}</h3>
        <p class="text-muted">{{ $featured['ringkasan'] }}</p>
        <div class="d-flex align-items-center justify-content-between">
            <small class="text-muted">📅 {{ $featured['tanggal'] }} · ⏱️ {{ $featured['menit'] }} menit baca</small>
            <x-button href="#" variant="accent" label="Baca Selengkapnya →" />
        </div>
    </div>
</div>

<div class="row g-4">
    @foreach ($artikel as $index => $art)
        @if ($index === 0) @continue @endif
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <x-badge color="secondary" text="{{ $art['kategori'] }}" />
                        <small class="text-muted">⏱️ {{ $art['menit'] }} menit</small>
                    </div>
                    <h5 class="fw-bold">{{ $art['emoji'] }} {{ $art['judul'] }}</h5>
                    <p class="text-muted small">{{ $art['ringkasan'] }}</p>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                    <small class="text-muted">📅 {{ $art['tanggal'] }}</small>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Baca →</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="text-center mt-5">
    <p class="text-muted">Menampilkan <strong>{{ count($artikel) }}</strong> artikel</p>
</div>

@endsection
