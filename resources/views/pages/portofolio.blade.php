@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')

<x-breadcrumb :items="[
    ['label' => 'Beranda',    'url' => route('home')],
    ['label' => 'Portofolio', 'url' => null],
]" />

<div class="mb-5">
    <h1 class="section-title fw-bold">Portofolio Proyek</h1>
    <p class="text-muted">Kumpulan proyek yang telah dikerjakan selama belajar Laravel.</p>
</div>

<div class="row g-4">
    @foreach ($proyek as $p)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:52px;height:52px;background:rgba(227,52,47,0.08);font-size:1.6rem;flex-shrink:0;">
                        {{ $p['emoji'] }}
                    </div>
                    @if ($p['status'] === 'Selesai')
                        <x-badge color="success" text="{{ $p['status'] }}" />
                    @elseif ($p['status'] === 'Dalam Proses')
                        <x-badge color="warning" text="{{ $p['status'] }}" />
                    @else
                        <x-badge color="secondary" text="{{ $p['status'] }}" />
                    @endif
                </div>

                <h5 class="fw-bold">{{ $p['judul'] }}</h5>
                <p class="text-muted small mb-3">{{ $p['deskripsi'] }}</p>

                {{-- Tipe proyek --}}
                <div class="mb-2">
                    <x-badge color="light" text="{{ $p['tipe'] }}" />
                </div>

                {{-- Teknologi --}}
                <div class="d-flex flex-wrap gap-1 mt-2">
                    @foreach ($p['teknologi'] as $tech)
                        <span class="badge rounded-pill"
                              style="background:rgba(227,52,47,0.1);color:var(--accent);font-weight:500;">
                            {{ $tech }}
                        </span>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Statistik --}}
<div class="row g-4 mt-5">
    @php
    $totalProyek    = count($proyek);
    $totalSelesai   = count(array_filter($proyek, fn($p) => $p['status'] === 'Selesai'));
    $totalProses    = count(array_filter($proyek, fn($p) => $p['status'] === 'Dalam Proses'));
    $totalRencana   = count(array_filter($proyek, fn($p) => $p['status'] === 'Perencanaan'));

    $stats = [
        ['angka' => $totalProyek,  'label' => 'Total Proyek',  'emoji' => '📁'],
        ['angka' => $totalSelesai, 'label' => 'Selesai',       'emoji' => '✅'],
        ['angka' => $totalProses,  'label' => 'Dalam Proses',  'emoji' => '🔄'],
        ['angka' => $totalRencana, 'label' => 'Perencanaan',   'emoji' => '📝'],
    ];
    @endphp
    @foreach ($stats as $s)
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:2rem;">{{ $s['emoji'] }}</div>
            <h3 class="fw-bold mb-0 mt-1" style="color:var(--accent);">{{ $s['angka'] }}</h3>
            <small class="text-muted">{{ $s['label'] }}</small>
        </div>
    </div>
    @endforeach
</div>

@endsection
