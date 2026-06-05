<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- @yield('title') akan diisi oleh halaman turunan --}}
    <title>@yield('title', 'Aplikasi Laravel') | Belajar Laravel</title>

    {{-- Vite akan mengelola aset CSS dan JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Slot untuk CSS tambahan khusus halaman tertentu --}}
    @stack('styles')
</head>
<body>
    {{-- ===== NAVIGASI ===== --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ url('/') }}">
                🔴 Belajar Laravel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kontak') }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ===== KONTEN UTAMA ===== --}}
    <main class="container my-4">
        {{-- DEBUG: show raw session values while troubleshooting alert issue --}}
        @if (session()->has('success') || session()->has('error'))
            <div style="padding:8px;border:2px dashed #6c757d;margin-bottom:12px;background:#f8f9fa;color:#2b2b2b;">
                <strong>DEBUG SESSION:</strong>
                @if(session()->has('success')) Success={{ session('success') }}; @endif
                @if(session()->has('error')) Error={{ session('error') }}; @endif
            </div>
        @endif
        {{-- Flash message untuk notifikasi --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-alert type="danger" :message="session('error')" />
        @endif

        {{-- @yield('content') akan diisi oleh konten halaman turunan --}}
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Belajar Laravel. Dibuat dengan ❤️ menggunakan Laravel 13.
            </p>

        </div>
    </footer>

    {{-- Slot untuk JavaScript tambahan khusus halaman tertentu --}}
    @stack('scripts')
</body>
</html>
