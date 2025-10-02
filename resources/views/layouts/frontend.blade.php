@php
    $setting = \App\Models\SiteSetting::first() ?? new \App\Models\SiteSetting();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'IPH Publik')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind & Alpine -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>

    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>[x-cloak] { display: none !important; }</style>
    @stack('style')
    @push('styles')
<style>
    .filter-bar {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem; /* Rounded corners */
        padding: 1rem;
        background-color: #f8f9fa; /* Warna latar sedikit abu-abu */
    }
</style>
@endpush
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<header class="bg-blue-900 text-white sticky top-0 z-50 shadow">
    <div class="scale-[0.75] origin-top">
        <div class="w-full px-4 py-2 flex flex-col md:flex-row items-center justify-between gap-2">
            <!-- Logo + Judul -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/' . ($setting->logo ?? 'images/logo-bps.png')) }}" class="h-10">
                <div>
                    <h1 class="text-base font-bold italic leading-tight tracking-wide">
                        {{ $setting->judul ?? 'Badan Pusat Statistik' }}
                    </h1>
                    <span class="text-sm font-semibold italic tracking-wide">
                        {{ $setting->subjudul ?? 'Kabupaten Tasikmalaya' }}
                    </span>
                </div>
            </div>

            <!-- Menu -->
            <nav class="flex gap-3 text-sm font-semibold mt-2 md:mt-0">
                <a href="{{ route('beranda') }}" class="hover:underline">Beranda</a>

                <!-- Dropdown -->
                <div class="relative" x-data="{ openDropdown: false }">
                    <button @click="openDropdown = !openDropdown"
                            class="hover:underline flex items-center gap-1 focus:outline-none">
                        Informasi Publik <span class="text-xs">▾</span>
                    </button>
                    <div x-show="openDropdown"
                         x-cloak
                         @click.away="openDropdown = false"
                         x-transition
                         class="absolute bg-white text-blue-900 rounded shadow-lg mt-2 z-50 w-48 text-sm">
                        <a href="https://ppid.bps.go.id/app/konten/0000/Profil-BPS.html" class="block px-4 py-2 hover:bg-blue-100">Tentang Kami</a>
                        <a href="https://ppid.bps.go.id/?mfd=0000" class="block px-4 py-2 hover:bg-blue-100">PPID</a>
                        <a href="https://ppid.bps.go.id/app/konten/0000/Layanan-BPS.html#pills-3" class="block px-4 py-2 hover:bg-blue-100">Kebijakan Diseminasi</a>
                        <a href="https://ppid.bps.go.id/app/konten/0000/Layanan-BPS.html" class="block px-4 py-2 hover:bg-blue-100">Informasi Layanan</a>
                        <a href="https://ppid.bps.go.id/app/keberatan_informasi" class="block px-4 py-2 hover:bg-blue-100">Pengaduan</a>
                    </div>
                </div>

                <a href="https://pst.bps.go.id/?_gl=1*utzofq*_ga*MTMyMjU4NzEyOS4xNzUzOTQ1OTIz*_ga_XXTTVXWHDB*czE3NTQ0NTA0NjEkbzUkZzAkdDE3NTQ0NTA0NjEkajYwJGwwJGgw"
                    class="hover:underline">
                    Layanan
                </a>

                <a href="{{ route('grafik') }}" class="hover:underline">Grafik</a>
            </nav>
        </div>
    </div>
</header>

<!-- BANNER RESPONSIF + ANIMASI -->
<div x-data="{ showBanner: true }" class="relative z-40 w-full">
    <!-- Banner -->
    <div 
        x-show="showBanner" 
        x-transition:enter="transition transform ease-out duration-500" 
        x-transition:enter-start="-translate-y-full opacity-0" 
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition transform ease-in duration-500"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-full opacity-0"
        x-cloak
        class="bg-blue-500 text-white px-4 py-3 md:py-4 md:px-6 text-sm md:text-base font-medium shadow-md flex flex-col md:flex-row justify-between items-start md:items-center w-full"
    >
        <div class="flex-1 max-w-7xl mx-auto">
            Selamat Datang di Website BPS Kabupaten Tasikmalaya. Silakan datang ke Pusat Pelayanan Terpadu (PST) BPS Kabupaten Tasikmalaya untuk mendapatkan Data dan Publikasi Statistik. PST dibuka untuk umum setiap Hari Senin s/d Jum'at Jam 08.00 - 15.30 WIB. Untuk sobat data yang berada di dalam atau di luar area Kabupaten Tasikmalaya, jika menginginkan layanan statistik secara online, silakan mengakses layanan chat kami. Dalam rangka peningkatan kualitas data dan pelayanan publik BPS Kabupaten Tasikmalaya, mohon partisipasi sobat data untuk mengisi Survei Kebutuhan Data (SKD) 2025 pada 
            <a href="https://skd.bps.go.id/SKD2025/web/entri/responden/blok1?token=HRmhlwqR4rVKy68IzR9GNRPC_Ky4DOub4CpB-icHgbkdLc-APf31gyurdiyzpAMShOR0THYJchMTSz5ov8IsvrDxUAWI5ILs-xrc" class="underline font-bold">link ini</a>. 
            Untuk Pengaduan dan Saran Layanan Statistik bisa klik 
            <a href="https://docs.google.com/forms/d/14P5UW4Dq_uZU5hC0qq3d0kw04oRCp8s3B9cFJoJT_ag/viewform?edit_requested=true" class="underline font-bold">link ini</a>.
        </div>
        <!-- Tombol X -->
        <button 
            @click="showBanner = false" 
            class="ml-auto md:ml-4 mt-2 md:mt-0 bg-white text-blue-500 rounded-xl w-8 h-8 flex items-center justify-center shadow">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>

    <!-- Tombol ▼ muncul saat disembunyikan -->
<div 
    x-show="!showBanner" 
    x-cloak 
    class="absolute top-0 right-4"
>
    <button 
        @click="showBanner = true" 
        class="bg-blue-500 text-white p-2 rounded-b-full shadow-md animate-bounce">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
</div>


<!-- KONTEN -->
<main class="w-full px-6 md:px-12 xl:px-24 py-10">
    @yield('content')
    @stack('scripts')
</main>

<!-- FOOTER -->
<footer class="bg-blue-900 text-white mt-10">
    <div class="scale-[0.75] origin-top">
        <div class="w-full px-6 py-8 flex flex-col md:flex-row flex-wrap items-start justify-between gap-8">
            <!-- Kiri -->
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ asset('storage/' . ($setting->logo_iph ?? 'images/logo-iph.png')) }}" class="h-12 w-auto">
                    <strong class="text-base font-semibold block">BPS Kabupaten Tasikmalaya</strong>
                </div>
                <p class="text-sm leading-relaxed mt-2">
                    {!! nl2br(e($setting->alamat ?? 'Jl. Raya Timur km 4 Cintaraja Singaparna Tasikmalaya 46417')) !!}<br>
                    <span class="block mt-1">📧 {{ $setting->email ?? 'bps3206@bps.go.id' }}</span>
                    <span class="block mt-1">📞 {{ $setting->telepon ?? '(0265) 549281' }}</span>
                </p>
                <img src="{{ asset('storage/' . ($setting->logo_berakhlak ?? 'images/logo-berakhlak.png')) }}" class="mt-6 h-20 w-auto rounded-md">
                <div class="flex gap-4 mt-3 text-xs">
                    <a href="https://manual-website-bps.readthedocs.io/id/latest/" class="hover:underline">Manual</a>
                    <a href="https://tasikmalayakab.bps.go.id/id/term-of-use" class="hover:underline">S&amp;K</a>
                    <a href="https://tasikmalayakab.bps.go.id/id/tautan" class="hover:underline">Tautan</a>
                </div>
            </div>

            <!-- Kanan -->
            <div class="flex flex-col md:flex-row gap-12 text-sm">
                <div>
                    <strong class="block mb-2 text-base font-semibold">Tentang Kami</strong>
                    <ul class="space-y-2">
                        <li><a href="https://ppid.bps.go.id/app/konten/3206/Profil-BPS.html" class="hover:underline">Profil BPS</a></li>
                        <li><a href="https://ppid.bps.go.id/?mfd=3206" class="hover:underline">PPID</a></li>
                        <li><a href="https://ppid.bps.go.id/app/konten/0000/Layanan-BPS.html#pills-3" class="hover:underline">Kebijakan Diseminasi</a></li>
                    </ul>
                </div>
                <div>
                    <strong class="block mb-2 text-base font-semibold">Tautan Lain</strong>
                    <ul class="space-y-2">
                        <li><a href="https://www.aseanstats.org/" class="hover:underline">ASEAN Stats</a></li>
                        <li><a href="https://fmsindonesia.id/" class="hover:underline">Forum Statistik</a></li>
                        <li><a href="https://rb.bps.go.id/" class="hover:underline">Reformasi Birokrasi</a></li>
                        <li><a href="https://spse.inaproc.id/" class="hover:underline">LPSE</a></li>
                        <li><a href="https://www.stis.ac.id/" class="hover:underline">STIS</a></li>
                        <li><a href="https://pusdiklat.bps.go.id/" class="hover:underline">Pusdiklat BPS</a></li>
                        <li><a href="https://jdih.web.bps.go.id/" class="hover:underline">JDIH BPS</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sosmed -->
        <div class="w-full px-6 pt-3 border-t border-white/30 flex flex-col md:flex-row justify-between items-center text-xs">
            <p class="text-sm font-semibold">&copy; {{ date('Y') }} Badan Pusat Statistik</p>
            <div class="flex gap-3 mt-3 md:mt-0">
                <a href="https://facebook.com/..." target="_blank" class="bg-blue-800 rounded-full h-10 w-10 flex items-center justify-center">
                    <img src="{{ asset('images/icon-fb.png') }}" class="h-7 w-7" alt="Facebook">
                </a>
                <a href="https://instagram.com/..." target="_blank" class="bg-blue-800 rounded-full h-10 w-10 flex items-center justify-center">
                    <img src="{{ asset('images/icon-ig.png') }}" class="h-11 w-11" alt="Instagram">
                </a>
                <a href="https://x.com/bpstasik/" target="_blank" class="bg-blue-800 rounded-full h-10 w-10 flex items-center justify-center">
                    <img src="{{ asset('images/icon-x.png') }}" class="h-8 w-8" alt="X (Twitter)">
                </a>
                <a href="https://youtube.com/@bpskabtasikmalaya3206" target="_blank" class="bg-blue-800 rounded-full h-10 w-10 flex items-center justify-center">
                    <img src="{{ asset('images/icon-yt.png') }}" class="h-7 w-7" alt="YouTube">
                </a>
            </div>
        </div>
    </div>
</footer>
@stack('script')
</body>
</html>
