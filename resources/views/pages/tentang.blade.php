@extends('layouts.app')
@section('title', 'Tentang')

@section('content')

<x-breadcrumb :items="[
    ['label' => 'Beranda',  'url' => route('home')],
    ['label' => 'Tentang',  'url' => null],
]" />

<div class="row g-5">

    <div class="col-md-7">
        <h1 class="section-title fw-bold">Tentang Modul Ini</h1>

        <p class="lead">
            Modul Praktikum <strong>Laravel 13</strong> adalah panduan lengkap untuk mempelajari
            pengembangan web modern menggunakan framework PHP yang paling populer di dunia.
        </p>
        <p>
            Modul ini dirancang untuk mahasiswa semester awal yang baru mulai belajar pemrograman web berbasis framework.
            Setiap bab disusun secara <em>sistematis</em> — mulai dari instalasi lingkungan hingga membangun proyek nyata —
            dengan pendekatan <strong>hands-on learning</strong> agar lebih mudah dipahami.
        </p>

        {{-- Info Box --}}
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📋 Info Modul</h5>
                <div class="row g-2">
                    @php
                    $info = [
                        ['label' => 'Versi Laravel',  'nilai' => 'Laravel 13.x'],
                        ['label' => 'Total Bab',      'nilai' => '9 Bab'],
                        ['label' => 'Bahasa',         'nilai' => 'Indonesia'],
                        ['label' => 'Level',          'nilai' => 'Pemula'],
                        ['label' => 'Tahun',          'nilai' => '2025/2026'],
                        ['label' => 'Tipe Belajar',   'nilai' => 'Hands-on'],
                    ];
                    @endphp
                    @foreach ($info as $i)
                    <div class="col-6">
                        <div class="d-flex justify-content-between p-2 rounded"
                             style="background: rgba(128,128,128,0.07);">
                            <span class="text-muted small">{{ $i['label'] }}</span>
                            <strong class="small">{{ $i['nilai'] }}</strong>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <h4 class="fw-bold mt-5 mb-3">📅 Riwayat Pengembangan</h4>
        @foreach ($timeline as $index => $item)
        <div class="d-flex gap-3 mb-3">
            <div class="flex-shrink-0 text-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                     style="width:40px;height:40px;background:var(--accent);font-size:0.7rem;">
                    {{ $item['tahun'] }}
                </div>
                @if (!$loop->last)
                    <div style="width:2px;height:24px;background:rgba(128,128,128,0.2);margin:0 auto;"></div>
                @endif
            </div>
            <p class="mt-2 mb-0">{{ $item['info'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- =====================
         KOLOM KANAN — TIM
    ====================== --}}
    <div class="col-md-5">
        <h4 class="fw-bold mb-4">👥 Tim Pengajar</h4>
        @foreach ($tim as $anggota)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:56px;height:56px;background:rgba(227,52,47,0.1);font-size:1.8rem;">
                    {{ $anggota['emoji'] }}
                </div>
                <div>
                    <h6 class="fw-bold mb-0">{{ $anggota['nama'] }}</h6>
                    <small class="text-muted">{{ $anggota['peran'] }}</small>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Tujuan Modul --}}
        <div class="card mt-4" style="border-left: 4px solid var(--accent);">
            <div class="card-body">
                <h5 class="fw-bold">🎯 Tujuan Modul</h5>
                <ul class="mb-0 ps-3">
                    <li>Memahami arsitektur MVC Laravel</li>
                    <li>Membuat aplikasi web CRUD</li>
                    <li>Mengimplementasikan autentikasi</li>
                    <li>Mengelola database dengan Eloquent ORM</li>
                    <li>Membangun dashboard admin lengkap</li>
                </ul>
            </div>
        </div>
    </div>

</div>

@endsection
