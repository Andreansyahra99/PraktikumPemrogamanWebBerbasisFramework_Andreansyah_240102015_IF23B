<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $fitur = [
        [
            'icon'  => '🚀',
            'judul' => 'MVC Architecture',
            'desk'  => 'Struktur kode yang rapi dan terorganisir dengan pola Model-View-Controller sehingga mudah dikembangkan dan dipelihara.',
        ],
        [
            'icon'  => '🗄️',
            'judul' => 'Eloquent ORM',
            'desk'  => 'Berinteraksi dengan database menggunakan Eloquent ORM yang intuitif dan powerful tanpa perlu menulis SQL secara manual.',
        ],
        [
            'icon'  => '🎨',
            'judul' => 'Blade Template',
            'desk'  => 'Template engine bawaan Laravel yang powerful dengan sintaks bersih, mendukung inheritance, components, dan reusable layouts.',
        ],
    ];

    return view('pages.home', compact('fitur'));
})->name('home');

Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu',  'emoji' => '👩‍🏫'],
        ['nama' => 'Firayza',                'peran' => 'Asisten Lab',     'emoji' => '👨‍💻'],
        ['nama' => 'Fahmy',                  'peran' => 'Asisten Lab',     'emoji' => '👨‍💻'],
    ];

    $timeline = [
        ['tahun' => '2025', 'info' => 'Modul versi 1.0 dirilis untuk semester genap 2024/2025'],
        ['tahun' => '2026', 'info' => 'Update ke Laravel 13 — versi 1.1 dengan perbaikan kode'],
        ['tahun' => '2026', 'info' => 'Penambahan Challenge & materi Blade Components'],
    ];

    return view('pages.tentang', compact('tim', 'timeline'));
})->name('tentang');

Route::get('/portofolio', function () {
    $proyek = [
        [
            'judul'    => 'Sistem Informasi Akademik',
            'deskripsi' => 'Aplikasi manajemen data mahasiswa, nilai, dan jadwal kuliah berbasis web.',
            'teknologi' => ['Laravel', 'MySQL', 'Bootstrap'],
            'emoji'    => '🎓',
            'status'   => 'Selesai',
            'tipe'     => 'Web App',
        ],
        [
            'judul'    => 'E-Commerce Toko Online',
            'deskripsi' => 'Platform belanja online lengkap dengan keranjang, checkout, dan dashboard admin.',
            'teknologi' => ['Laravel', 'Livewire', 'Tailwind'],
            'emoji'    => '🛒',
            'status'   => 'Selesai',
            'tipe'     => 'Web App',
        ],
        [
            'judul'    => 'REST API Blog',
            'deskripsi' => 'Backend API untuk platform blog dengan autentikasi JWT dan dokumentasi Swagger.',
            'teknologi' => ['Laravel', 'Sanctum', 'MySQL'],
            'emoji'    => '📡',
            'status'   => 'Selesai',
            'tipe'     => 'API',
        ],
        [
            'judul'    => 'Dashboard Analytics',
            'deskripsi' => 'Dashboard visualisasi data penjualan dengan grafik interaktif real-time.',
            'teknologi' => ['Laravel', 'Chart.js', 'Bootstrap'],
            'emoji'    => '📊',
            'status'   => 'Dalam Proses',
            'tipe'     => 'Dashboard',
        ],
        [
            'judul'    => 'Sistem Absensi QR Code',
            'deskripsi' => 'Absensi mahasiswa menggunakan QR Code yang di-generate otomatis tiap sesi.',
            'teknologi' => ['Laravel', 'QR Library', 'Bootstrap'],
            'emoji'    => '📱',
            'status'   => 'Selesai',
            'tipe'     => 'Web App',
        ],
        [
            'judul'    => 'Forum Diskusi Mahasiswa',
            'deskripsi' => 'Platform diskusi antar mahasiswa dengan fitur voting, komentar, dan kategori.',
            'teknologi' => ['Laravel', 'Vue.js', 'MySQL'],
            'emoji'    => '💬',
            'status'   => 'Perencanaan',
            'tipe'     => 'Web App',
        ],
    ];

    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

Route::get('/blog', function () {
    $artikel = [
        [
            'judul'    => 'Memahami MVC di Laravel 13',
            'ringkasan' => 'MVC (Model-View-Controller) adalah pola arsitektur yang memisahkan logika bisnis, tampilan, dan kontrol alur data aplikasi.',
            'kategori' => 'Tutorial',
            'tanggal'  => '1 Juni 2026',
            'emoji'    => '🏗️',
            'menit'    => 8,
        ],
        [
            'judul'    => 'Blade Template: Tips & Tricks',
            'ringkasan' => 'Kumpulan tips berguna saat bekerja dengan Blade Template Engine, mulai dari directive tersembunyi hingga optimasi performa.',
            'kategori' => 'Tips',
            'tanggal'  => '3 Juni 2026',
            'emoji'    => '🎨',
            'menit'    => 6,
        ],
        [
            'judul'    => 'Eloquent ORM: Relasi Database',
            'ringkasan' => 'Panduan lengkap memahami relasi One-to-One, One-to-Many, dan Many-to-Many menggunakan Eloquent ORM di Laravel.',
            'kategori' => 'Tutorial',
            'tanggal'  => '5 Juni 2026',
            'emoji'    => '🔗',
            'menit'    => 12,
        ],
        [
            'judul'    => 'Kenapa Laravel Populer di 2025?',
            'ringkasan' => 'Analisis mengapa Laravel tetap menjadi pilihan utama developer PHP di seluruh dunia meski banyak framework baru bermunculan.',
            'kategori' => 'Opini',
            'tanggal'  => '4 Juni 2026',
            'emoji'    => '🌟',
            'menit'    => 5,
        ],
        [
            'judul'    => 'Menggunakan Vite di Laravel 13',
            'ringkasan' => 'Panduan penggunaan Vite sebagai asset bundler di Laravel 13, menggantikan Laravel Mix dengan performa Hot Reload yang jauh lebih cepat.',
            'kategori' => 'Tutorial',
            'tanggal'  => '2 Juni 2026',
            'emoji'    => '⚡',
            'menit'    => 7,
        ],
        [
            'judul'    => 'Artisan CLI: Perintah Wajib Tahu',
            'ringkasan' => 'Daftar perintah Artisan yang wajib dikuasai setiap developer Laravel, beserta penjelasan fungsi dan contoh penggunaannya.',
            'kategori' => 'Referensi',
            'tanggal'  => '6 Juni 2026',
            'emoji'    => '🔧',
            'menit'    => 10,
        ],
    ];

    return view('pages.blog', compact('artikel'));
})->name('blog');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');
