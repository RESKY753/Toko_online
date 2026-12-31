<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- @yield('title', 'PasarKita') --}}
    <title>PasarKita — Marketplace Belanja Online</title>

    {{-- Font Inter untuk keterbacaan angka dan harga yang presisi --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Saat pindah ke Laravel Vite, aktifkan ini dan hapus CDN di bawah: --}}
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        shopee: {
                            DEFAULT: '#EE4D2D',
                            dark: '#D73211',
                            top: '#F53D2D',
                            end: '#FF6633',
                            soft: '#FFF4F0',
                            border: '#FECFC4',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Header gradien khas Shopee */
        .shopee-header {
            background: linear-gradient(180deg, #F53D2D 0%, #FF6633 100%);
        }

        /* Background gradien halaman login/register */
        .shopee-auth-bg {
            background: linear-gradient(135deg, #EE4D2D 0%, #FF6B3D 100%);
        }

        /* Animasi masuk halus saat scroll */
        .reveal {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hilangkan scrollbar kasar pada strip horizontal mobile */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Transisi slide banner */
        .banner-slide {
            transition: opacity 0.45s ease;
        }

        .shopee-header {
            background: linear-gradient(180deg, #F53D2D 0%, #FF6633 100%);
        }

        /* Garis amplop merah-biru khas alamat Shopee */
        .shopee-envelope-line {
            height: 3px;
            width: 100%;
            background-image: repeating-linear-gradient(45deg,
                    #6FA6D6 0px, #6FA6D6 33px,
                    transparent 33px, transparent 41px,
                    #F18D9B 41px, #F18D9B 74px,
                    transparent 74px, transparent 82px);
        }

        @keyframes panelFade {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .panel-animate {
            animation: panelFade 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    {{-- Wadah CSS khusus per halaman lewat @push('styles') --}}
    @stack('styles')
</head>

<body class="min-h-screen flex flex-col bg-[#F5F5F5] text-slate-800 font-sans antialiased overflow-x-hidden pb-28">

    <!-- ================================================================
         HEADER UTAMA KHAS SHOPEE (Sticky)
         ================================================================ -->
    @if (session('role') !== 'admin' && request()->routeIs('home', 'produk.show'))
        <header class="sticky top-0 z-40 shopee-header text-white shadow-md">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                {{-- Baris Utilitas Atas (Desktop & Tablet) --}}
                <div
                    class="hidden sm:flex items-center justify-between h-8 text-[12px] text-white/90 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <a href="#rekomendasi" class="hover:text-white transition-colors">Seller Centre</a>
                        <span class="w-px h-3 bg-white/30"></span>
                        <a href="#kategori" class="hover:text-white transition-colors">Kategori Pilihan</a>
                        <span class="w-px h-3 bg-white/30"></span>
                        <a href="#flash-sale" class="hover:text-white transition-colors">Flash Sale Harian</a>
                    </div>

                    <div class="flex items-center gap-4">
                        <a href="pesanan/index.blade.php"
                            class="inline-flex items-center gap-1 hover:text-white transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            Notifikasi
                        </a>
                        <a href="#keunggulan" class="hover:text-white transition-colors">Bantuan</a>
                        <span class="w-px h-3 bg-white/30"></span>
                        <a href="auth/register.blade.php"
                            class="font-semibold hover:text-white transition-colors">Daftar</a>
                        <span class="w-px h-3 bg-white/30"></span>
                        <a href="auth/login.blade.php" class="font-semibold hover:text-white transition-colors">Log
                            In</a>
                    </div>
                </div>

                {{-- Baris Utama: Logo + Search Bar Besar + Keranjang --}}
                {{-- justify-between menjaga logo di kiri & keranjang di kanan saat search bar disembunyikan --}}
                <div class="py-3 sm:py-3.5 flex items-center justify-between gap-3 sm:gap-6">
                    {{-- Logo Brand --}}
                    {{-- Laravel: <a href="{{ route('home') }}"> --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 group">
                        <span
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white text-shopee flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2a4 4 0 0 0-4 4H5a1 1 0 0 0-1 1.08l1.2 13A2 2 0 0 0 7.19 22h9.62a2 2 0 0 0 1.99-1.92l1.2-13A1 1 0 0 0 19 6h-3a4 4 0 0 0-4-4Zm0 2a2 2 0 0 1 2 2h-4a2 2 0 0 1 2-2Zm0 6c1.66 0 3 .9 3 2.15 0 1.1-.88 1.72-2.22 2.02l-1.08.25c-.58.13-.88.34-.88.7 0 .42.5.73 1.24.73.82 0 1.38-.35 1.56-.88l1.56.45c-.34 1.2-1.48 1.96-3.12 1.96-1.76 0-3-.94-3-2.25 0-1.15.86-1.76 2.2-2.06l1.08-.24c.58-.13.9-.32.9-.68 0-.4-.46-.68-1.14-.68-.74 0-1.26.32-1.44.82l-1.54-.48C9.32 10.7 10.42 10 12 10Z" />
                            </svg>
                        </span>
                        <span class="hidden sm:flex flex-col leading-none">
                            <span class="text-xl font-extrabold tracking-tight">PasarKita</span>
                            <span class="text-[10px] font-medium text-white/80 tracking-wide">Official
                                Marketplace</span>
                        </span>
                    </a>

                    {{-- Search Bar hanya tampil di route home & produk.* (sesuaikan dengan ->name() di routes/web.php)
                            --}}

                    {{-- Search Bar Besar di Tengah --}}
                    {{-- Laravel: <form action="{{-- route('produk.search')" method="GET"> --}}
                    <form action="" method="GET" class="flex-1 min-w-0">
                        <div class="bg-white rounded-md p-1 flex items-center shadow-sm">
                            <input type="search" name="q"
                                placeholder="Cari headphone, jam tangan, tumbler, tas kerja..."
                                class="w-full h-8 sm:h-9 px-3 text-[13px] sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none bg-transparent min-w-0">
                            <button type="submit" aria-label="Cari produk"
                                class="h-8 sm:h-9 px-4 sm:px-6 rounded-[4px] bg-shopee hover:bg-shopee-dark active:scale-95 text-white flex items-center justify-center transition shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                    stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </button>
                        </div>
                        {{-- Kata kunci populer ala Shopee --}}
                        <div class="hidden md:flex items-center gap-3 mt-1.5 text-[11px] text-white/90 truncate">
                            <a href="#rekomendasi" class="hover:underline">Headphone ANC</a>
                            <a href="#rekomendasi" class="hover:underline">Jam Tangan Pria</a>
                            <a href="#rekomendasi" class="hover:underline">Tas Ransel Anti Air</a>
                            <a href="#rekomendasi" class="hover:underline">Lampu Meja LED</a>
                            <a href="#rekomendasi" class="hover:underline">Tumbler 500ml</a>
                            <a href="#rekomendasi" class="hover:underline">Sneakers Minimalis</a>
                        </div>
                    </form>
                    {{-- Ikon Keranjang dengan Badge --}}
                    {{-- Laravel: <a href=""> --}}
                    <a href="{{ route('keranjang.index') }}" aria-label="Keranjang Belanja"
                        class="relative p-2 rounded-xl hover:bg-white/15 active:scale-95 transition shrink-0">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="1.9"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>

                        <span
                            class="absolute top-0.5 right-0 min-w-[20px] h-[18px] px-1 rounded-full bg-white text-shopee text-[11px] font-bold flex items-center justify-center border border-shopee shadow-sm tabular-nums leading-none">
                            @if (($cartCount ?? 0) > 0)
                                {{ $cartCount }}
                            @else
                                0
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </header>
    @endif

    {{-- Modal Popup Notifikasi (mulai tersembunyi, masuk halus setelah delay 1 detik) --}}
    @php
        $flashErr = session('error');
        $isError = filled($flashErr);
        $flashMsg = $isError ? $flashErr : session('success');
    @endphp
    @if (filled($flashMsg))
        <div id="flashModal" role="{{ $isError ? 'alertdialog' : 'dialog' }}" aria-modal="true"
            aria-labelledby="flashModalTitle" aria-describedby="flashModalDesc"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-500 ease-out">
            <div id="flashModalCard"
                class="w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6 text-center opacity-0 scale-95 translate-y-4 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
                <div
                    class="mx-auto w-14 h-14 rounded-full flex items-center justify-center mb-4 {{ $isError ? 'bg-red-50 text-red-500 ring-8 ring-red-50/60' : 'bg-emerald-50 text-emerald-500 ring-8 ring-emerald-50/60' }}">
                    @if ($isError)
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    @else
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    @endif
                </div>

                <h3 id="flashModalTitle" class="text-lg font-bold text-slate-900">
                    {{ $isError ? 'Terjadi Kesalahan' : 'Berhasil' }}
                </h3>
                <p id="flashModalDesc" class="mt-2 text-sm text-slate-600 leading-relaxed break-words">
                    {{ $flashMsg }}
                </p>

                <button type="button" id="closeFlashModal"
                    class="mt-6 w-full h-10 rounded-lg text-sm font-semibold text-white transition active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $isError ? 'bg-shopee hover:bg-shopee-dark focus:ring-shopee' : 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500' }}">
                    {{ $isError ? 'Mengerti' : 'OK' }}
                </button>
            </div>
        </div>
    @endif

    @yield('content')

    <!-- ================================================================
         BOTTOM NAVIGATION MENGAMBANG (Status aktif otomatis sesuai route/URL)
         ================================================================ -->
    @php
        $navBase = 'flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl transition-all
                active:scale-95';
        $navAktif = 'text-shopee bg-shopee-soft font-semibold';
        $navNormal = 'text-slate-600 hover:text-shopee hover:bg-shopee-soft/60 font-medium';

        $isAdmin = session('role') === 'admin';

        // Cek route name maupun path URL agar tetap akurat walau ada route yang belum diberi ->name()
        $isDashboard =
            request()->routeIs('indexSeller', 'produkArsip', 'produkCreate', 'produk.edit') ||
            request()->is('dashboard', 'arsip', 'create', 'produk/*/edit');
        $isHome = request()->routeIs('home', 'produk.*') || request()->is('/', 'produk', 'produk/*');
        $isKeranjang = request()->routeIs('keranjang.*') || request()->is('keranjang', 'keranjang/*');
        $isPesanan = request()->routeIs('pesanan.*') || request()->is('pesanan', 'pesanan/*');
        $isAkun =
            request()->routeIs('login', 'login.*', 'register', 'register.*', 'akun.*', 'profil.*') ||
            request()->is('login', 'register', 'akun', 'akun/*', 'profil', 'profil/*');
    @endphp
    <nav aria-label="Navigasi Utama"
        class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-[0_10px_30px_rgba(15,23,42,0.12)] rounded-2xl px-2 py-1.5 flex items-center justify-center gap-1 sm:gap-2">

        @if ($isAdmin)
            {{-- NAV KHUSUS ADMIN: Dashboard & Akun --}}
            <a href="{{ route('indexSeller') }}" @if ($isDashboard) aria-current="page" @endif
                class="{{ $navBase }} {{ $isDashboard ? $navAktif : $navNormal }}">
                @if ($isDashboard)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                        <path
                            d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                @endif
                <span class="text-[10px] sm:text-[11px] mt-0.5">Dashboard</span>
            </a>

            <a href="{{ route('akun.index') }}" @if ($isAkun) aria-current="page" @endif
                class="{{ $navBase }} {{ $isAkun ? $navAktif : $navNormal }}">
                @if ($isAkun)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                            clip-rule="evenodd" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                @endif
                <span class="text-[10px] sm:text-[11px] mt-0.5">Akun</span>
            </a>
        @else
            {{-- NAV CUSTOMER / GUEST --}}
            <a href="{{ url('/') }}" @if ($isHome) aria-current="page" @endif
                class="{{ $navBase }} {{ $isHome ? $navAktif : $navNormal }}">
                @if ($isHome)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                        <path
                            d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                @endif
                <span class="text-[10px] sm:text-[11px] mt-0.5">Katalog</span>
            </a>

            <a href="{{ route('keranjang.index') }}" @if ($isKeranjang) aria-current="page" @endif
                class="relative {{ $navBase }} {{ $isKeranjang ? $navAktif : $navNormal }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="{{ $isKeranjang ? '2.4' : '2' }}" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span
                    class="absolute top-1 right-4 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">{{ $cartCount ?? 0 }}</span>
                <span class="text-[10px] sm:text-[11px] mt-0.5">Keranjang</span>
            </a>

            <a href="" @if ($isPesanan) aria-current="page" @endif
                class="{{ $navBase }} {{ $isPesanan ? $navAktif : $navNormal }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="{{ $isPesanan ? '2.4' : '2' }}" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                </svg>
                <span class="text-[10px] sm:text-[11px] mt-0.5">Pesanan</span>
            </a>

            <a href="{{ route('akun.index') }}" @if ($isAkun) aria-current="page" @endif
                class="{{ $navBase }} {{ $isAkun ? $navAktif : $navNormal }}">
                @if ($isAkun)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                            clip-rule="evenodd" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                @endif
                <span class="text-[10px] sm:text-[11px] mt-0.5">Akun</span>
            </a>
        @endif
    </nav>
    <!-- ================================================================
         JS RINGAN (Animasi Scroll, Carousel Banner, Countdown Flash Sale)
         ================================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Scroll Reveal Animation dengan IntersectionObserver
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => entry.target.classList.add('is-visible'), index * 55);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08
            });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            // 2. Banner Carousel Ringan
            const slides = document.querySelectorAll('.banner-slide');
            const dots = document.querySelectorAll('.banner-dot');
            let currentSlide = 0;

            function showSlide(index) {
                currentSlide = (index + slides.length) % slides.length;
                slides.forEach((s, i) => {
                    const active = i === currentSlide;
                    s.classList.toggle('opacity-100', active);
                    s.classList.toggle('opacity-0', !active);
                    s.classList.toggle('pointer-events-none', !active);
                });
                dots.forEach((d, i) => {
                    const active = i === currentSlide;
                    d.classList.toggle('w-5', active);
                    d.classList.toggle('bg-white', active);
                    d.classList.toggle('w-1.5', !active);
                    d.classList.toggle('bg-white/50', !active);
                });
            }

            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            if (prevBtn && nextBtn && slides.length > 0) {
                prevBtn.addEventListener('click', () => showSlide(currentSlide - 1));
                nextBtn.addEventListener('click', () => showSlide(currentSlide + 1));
                dots.forEach(d => d.addEventListener('click', () => showSlide(Number(d.dataset.dot))));
                setInterval(() => showSlide(currentSlide + 1), 6000);
            }

            // 3. Countdown Timer Flash Sale (Loop visual 2 jam+)
            let sisaDetik = (2 * 3600) + (14 * 60) + 38;
            const elJam = document.getElementById('fs-jam');
            const elMenit = document.getElementById('fs-menit');
            const elDetik = document.getElementById('fs-detik');
            if (elJam && elMenit && elDetik) {
                setInterval(() => {
                    sisaDetik = sisaDetik > 0 ? sisaDetik - 1 : 2 * 3600;
                    const j = Math.floor(sisaDetik / 3600);
                    const m = Math.floor((sisaDetik % 3600) / 60);
                    const d = sisaDetik % 60;
                    elJam.textContent = String(j).padStart(2, '0');
                    elMenit.textContent = String(m).padStart(2, '0');
                    elDetik.textContent = String(d).padStart(2, '0');
                }, 1000);
            }

            // 4. Tampilkan modal notifikasi halus setelah delay 1 detik & tutup (tombol, area gelap, Escape)
            const flashModal = document.getElementById('flashModal');
            if (flashModal) {
                const flashCard = document.getElementById('flashModalCard');
                const closeBtn = document.getElementById('closeFlashModal');
                const onEsc = (e) => {
                    if (e.key === 'Escape') closeModal();
                };
                const openTimer = setTimeout(() => {
                    flashModal.classList.remove('opacity-0', 'pointer-events-none');
                    flashCard?.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                    closeBtn?.focus();
                }, 500);
                const closeModal = () => {
                    clearTimeout(openTimer);
                    flashModal.remove();
                    document.removeEventListener('keydown', onEsc);
                };
                closeBtn?.addEventListener('click', closeModal);
                flashModal.addEventListener('click', (e) => {
                    if (e.target === flashModal) closeModal();
                });
                document.addEventListener('keydown', onEsc);
            }
        });
    </script>

    {{-- Wadah JS khusus per halaman lewat @push('scripts') --}}
    @stack('scripts')
</body>

</html>
