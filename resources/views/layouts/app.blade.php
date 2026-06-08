<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portfolio') | Challenge Bab 2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        :root {
            --accent: #e3342f;
            --accent-hover: #c0392b;
            --nav-height: 64px;
        }

        /* Smooth transition bonus */
        html,
        body,
        .card,
        .navbar,
        footer,
        .list-group-item,
        .btn,
        .form-control,
        .form-select {
            transition:
                background-color 0.3s ease,
                color 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease;
        }

        body {
            padding-top: var(--nav-height);
        }

        .navbar {
            height: var(--nav-height);
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        .navbar-brand span {
            color: var(--accent);
        }

        .nav-link.active-link {
            color: var(--accent) !important;
            font-weight: 600;
        }

        #darkModeToggle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.3);
            background: transparent;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
        }

        #darkModeToggle:hover {
            background: rgba(255,255,255,0.15);
            transform: rotate(20deg);
        }

        .card {
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.13) !important;
        }

        footer {
            border-top: 1px solid rgba(128,128,128,0.2);
        }

        .btn-accent {
            background-color: var(--accent);
            color: white;
            border: none;
        }

        .btn-accent:hover {
            background-color: var(--accent-hover);
            color: white;
        }

        .section-title {
            position: relative;
            padding-bottom: 12px;
            margin-bottom: 28px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 48px;
            height: 3px;
            background-color: var(--accent);
            border-radius: 4px;
        }

        [data-bs-theme="dark"] .card {
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
        }

        [data-bs-theme="dark"] .card:hover {
            box-shadow: 0 10px 35px rgba(0,0,0,0.4) !important;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <span>●</span> DevPortfolio
            </a>

            <button class="navbar-toggler border-0"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">

                <ul class="navbar-nav mx-auto gap-1">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active-link' : '' }}"
                           href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active-link' : '' }}"
                           href="{{ route('tentang') }}">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portofolio') ? 'active-link' : '' }}"
                           href="{{ route('portofolio') }}">
                            Portofolio
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog') ? 'active-link' : '' }}"
                           href="{{ route('blog') }}">
                            Blog
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active-link' : '' }}"
                           href="{{ route('kontak') }}">
                            Kontak
                        </a>
                    </li>

                </ul>

                {{-- Dark Mode Toggle --}}
                <button id="darkModeToggle"
                        title="Toggle Dark/Light Mode"
                        aria-label="Toggle Dark Mode">
                    🌙
                </button>

            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main class="container my-4">

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-alert type="danger" :message="session('error')" />
        @endif

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <span class="fw-bold">
                        <span style="color:var(--accent)">●</span>
                        DevPortfolio
                    </span>

                    <span class="text-muted ms-2">
                        — Dibuat dengan ❤️ menggunakan Laravel 13
                    </span>
                </div>

                <div class="col-md-6 text-center text-md-end">
                    <small class="text-muted">
                        &copy; {{ date('Y') }}
                        Challenge Bab 2.
                        All rights reserved.
                    </small>
                </div>

            </div>
        </div>
    </footer>

    {{-- DARK MODE SCRIPT --}}
    @push('scripts')
    <script>
        (function () {

            const htmlEl = document.documentElement;

            function applyTheme(theme) {

                htmlEl.setAttribute('data-bs-theme', theme);

                const toggleBtn =
                    document.getElementById('darkModeToggle');

                if (toggleBtn) {

                    toggleBtn.textContent =
                        theme === 'dark'
                            ? '☀️'
                            : '🌙';

                    toggleBtn.title =
                        theme === 'dark'
                            ? 'Ganti ke Light Mode'
                            : 'Ganti ke Dark Mode';
                }
            }

            // Restore preference dari localStorage
            const savedTheme =
                localStorage.getItem('theme') || 'light';

            applyTheme(savedTheme);

            document.addEventListener('DOMContentLoaded', function () {

                const toggleBtn =
                    document.getElementById('darkModeToggle');

                if (!toggleBtn) return;

                toggleBtn.addEventListener('click', function () {

                    const current =
                        htmlEl.getAttribute('data-bs-theme');

                    const next =
                        current === 'dark'
                            ? 'light'
                            : 'dark';

                    localStorage.setItem('theme', next);

                    applyTheme(next);
                });

            });

        })();
    </script>
    @endpush

    @stack('scripts')

</body>
</html>
