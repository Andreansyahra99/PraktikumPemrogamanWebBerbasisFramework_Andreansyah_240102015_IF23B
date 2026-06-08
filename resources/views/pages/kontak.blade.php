@extends('layouts.app')
@section('title', 'Kontak')

@section('content')

<x-breadcrumb :items="[
    ['label' => 'Beranda', 'url' => route('home')],
    ['label' => 'Kontak',  'url' => null],
]" />

<div class="row g-5">
    <div class="col-md-7">
        <h1 class="section-title fw-bold">Hubungi Kami</h1>
        <p class="text-muted mb-4">
            Ada pertanyaan tentang modul atau ingin berkolaborasi? Kirim pesan dan kami akan merespons secepatnya.
        </p>

        <x-alert type="info" message="💡 Form ini hanya tampilan (belum berfungsi). Akan diimplementasikan di Bab berikutnya dengan Route POST dan validasi." />

        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama Anda" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Email</label>
                    <input type="email" class="form-control" placeholder="nama@email.com" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subjek</label>
                    <select class="form-select" disabled>
                        <option>Pertanyaan tentang Modul</option>
                        <option>Laporan Bug / Error</option>
                        <option>Saran & Masukan</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Pesan</label>
                    <textarea class="form-control" rows="5"
                              placeholder="Tulis pesan Anda di sini..." disabled></textarea>
                </div>
                <x-button href="#" variant="accent" label="Kirim Pesan ✉️" />
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <h4 class="fw-bold mb-4">📍 Informasi Kontak</h4>

        @php
        $kontak = [
            ['icon' => '📧', 'label' => 'Email',    'nilai' => 'admin@laravel.test'],
            ['icon' => '📞', 'label' => 'Telepon',  'nilai' => '0812-3456-7890'],
            ['icon' => '🏢', 'label' => 'Alamat',   'nilai' => 'Bandung, Jawa Barat, Indonesia'],
            ['icon' => '⏰', 'label' => 'Jam Kerja', 'nilai' => 'Senin–Jumat, 08.00–17.00'],
        ];
        @endphp

        @foreach ($kontak as $item)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(227,52,47,0.1);font-size:1.3rem;">
                    {{ $item['icon'] }}
                </div>
                <div>
                    <small class="text-muted d-block">{{ $item['label'] }}</small>
                    <span class="fw-semibold">{{ $item['nilai'] }}</span>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Social Media --}}
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">🌐 Media Sosial</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <x-badge color="primary"   text="GitHub" />
                    <x-badge color="info"      text="LinkedIn" />
                    <x-badge color="danger"    text="Instagram" />
                    <x-badge color="secondary" text="Twitter/X" />
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
