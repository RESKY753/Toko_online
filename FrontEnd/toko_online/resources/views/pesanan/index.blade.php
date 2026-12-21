<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Laravel: @extends('layouts.app') --}}
    <title>Pesanan Saya — PasarKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        shopee: {
                            DEFAULT: '#EE4D2D',
                            dark: '#D73211',
                            soft: '#FFF4F0',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .shopee-header {
            background: linear-gradient(180deg, #F53D2D 0%, #FF6633 100%);
        }

        .reveal {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-[#F5F5F5] text-slate-800 font-sans antialiased overflow-x-hidden pb-28">

    {{-- Header Shopee --}}
    <header class="sticky top-0 z-40 shopee-header text-white shadow-md">
        <div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="../home.blade.php" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-white text-shopee flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 2a4 4 0 0 0-4 4H5a1 1 0 0 0-1 1.08l1.2 13A2 2 0 0 0 7.19 22h9.62a2 2 0 0 0 1.99-1.92l1.2-13A1 1 0 0 0 19 6h-3a4 4 0 0 0-4-4Zm0 2a2 2 0 0 1 2 2h-4a2 2 0 0 1 2-2Z" />
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight">PasarKita</span>
                <span class="w-px h-5 bg-white/40"></span>
                <span class="text-sm sm:text-base font-medium">Pesanan Saya</span>
            </a>
            <a href="../home.blade.php"
                class="text-xs font-semibold bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-full transition">Belanja
                Lagi</a>
        </div>
    </header>

    {{-- @section('content') --}}
    <main class="max-w-5xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-4 flex-1">

        {{-- Strip Tab Status ala Shopee --}}
        <nav class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-x-auto no-scrollbar">
            <div class="flex min-w-max sm:grid sm:grid-cols-5 text-xs sm:text-sm">
                <button type="button" data-status="semua"
                    class="status-tab px-5 py-3.5 border-b-2 border-shopee text-shopee font-bold transition whitespace-nowrap">Semua</button>
                <button type="button" data-status="dikemas"
                    class="status-tab px-5 py-3.5 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium transition whitespace-nowrap">Dikemas</button>
                <button type="button" data-status="dikirim"
                    class="status-tab px-5 py-3.5 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium transition whitespace-nowrap">Dikirim</button>
                <button type="button" data-status="selesai"
                    class="status-tab px-5 py-3.5 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium transition whitespace-nowrap">Selesai</button>
                <button type="button" data-status="dibatalkan"
                    class="status-tab px-5 py-3.5 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium transition whitespace-nowrap">Dibatalkan</button>
            </div>
        </nav>

        {{-- Search Pesanan --}}
        <div class="relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
            </svg>
            <input id="searchOrder" type="search" placeholder="Cari berdasarkan Nomor Pesanan atau Nama Produk..."
                class="w-full h-10 pl-10 pr-4 rounded-lg bg-slate-200/70 focus:bg-white border border-transparent focus:border-shopee text-xs sm:text-sm focus:outline-none transition">
        </div>

        {{-- Daftar Kartu Pesanan (Sesuai tabel pesanans: id, user_id, produk_id, qty, created_at) --}}
        {{-- Laravel: @foreach($pesanans as $pesanan) ... @endforeach --}}
        <div id="orderList" class="space-y-3.5">

            {{-- Pesanan 1: Dikemas --}}
            <article data-status="dikemas"
                class="order-card reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                        <span class="font-bold text-slate-900">PasarKita Official Store</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500 tabular-nums">#PK-1024</span>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">Sedang
                        Dikemas</span>
                </div>
                <div class="p-4 sm:p-5 flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full">
                            <rect width="120" height="120" fill="#ECEFF4" />
                            <path d="M34 64C34 44 45 31 60 31C75 31 86 44 86 64" stroke="#1E293B" stroke-width="7"
                                fill="none" />
                            <rect x="26" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                            <rect x="80" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">Headphone Wireless Studio
                            ANC Minimalist Matte Black</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Varian: Matte Black • Qty: 1 • 17 Des 2026</p>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-slate-700 tabular-nums shrink-0">Rp
                        489.000</span>
                </div>
                <div
                    class="px-4 sm:px-5 py-3.5 bg-[#FFFDFB] border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-500">
                        Penjual sedang menyiapkan paketmu untuk diserahkan ke kurir.
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-4">
                        <div class="text-right">
                            <span class="text-[11px] text-slate-500">Total Pesanan:</span>
                            <span class="text-base font-extrabold text-shopee ml-1 tabular-nums">Rp 489.000</span>
                        </div>
                        <button type="button"
                            class="toast-trigger px-4 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">Hubungi
                            Penjual</button>
                    </div>
                </div>
            </article>

            {{-- Pesanan 2: Dikirim --}}
            <article data-status="dikirim"
                class="order-card reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-[10px] font-bold bg-shopee text-white px-1.5 py-0.5 rounded">Star+</span>
                        <span class="font-bold text-slate-900">PasarKita Gear</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500 tabular-nums">#PK-1021</span>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70">Dalam
                        Pengiriman</span>
                </div>
                <div class="p-4 sm:p-5 flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-[#EDF1F5] shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full">
                            <rect width="120" height="120" fill="#EDF1F5" />
                            <rect x="34" y="32" width="52" height="63" rx="11" fill="#334155" />
                            <rect x="41" y="61" width="38" height="25" rx="5" fill="#475569" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">Tas Ransel Kanvas Anti
                            Air 15.6 Inch Harian Kerja</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Warna: Slate Navy • Qty: 1 • 15 Des 2026</p>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-slate-700 tabular-nums shrink-0">Rp
                        275.000</span>
                </div>
                <div
                    class="px-4 sm:px-5 py-3.5 bg-[#FFFDFB] border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-emerald-700 font-medium flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
                        </svg>
                        Paket telah tiba di Gudang Sortir Kota Bandung
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-4">
                        <div class="text-right">
                            <span class="text-[11px] text-slate-500">Total Pesanan:</span>
                            <span class="text-base font-extrabold text-shopee ml-1 tabular-nums">Rp 275.000</span>
                        </div>
                        <button type="button"
                            class="toast-trigger px-4 py-2 rounded-md bg-shopee hover:bg-shopee-dark text-white text-xs font-bold transition active:scale-95">Pesanan
                            Diterima</button>
                    </div>
                </div>
            </article>

            {{-- Pesanan 3: Selesai --}}
            <article data-status="selesai"
                class="order-card reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                        <span class="font-bold text-slate-900">PasarKita Official Store</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500 tabular-nums">#PK-1019</span>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Selesai</span>
                </div>
                <div class="p-4 sm:p-5 flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-[#F2EFEA] shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full">
                            <rect width="120" height="120" fill="#F2EFEA" />
                            <rect x="49" y="17" width="22" height="86" rx="4" fill="#78350F" />
                            <circle cx="60" cy="60" r="24" fill="#FFFFFF" stroke="#94A3B8" stroke-width="3" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">Jam Tangan Analog Kulit
                            Asli Chronograph Silver</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Strap: Cokelat Tua • Qty: 2 • 10 Des 2026</p>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-slate-700 tabular-nums shrink-0">Rp
                        698.000</span>
                </div>
                <div
                    class="px-4 sm:px-5 py-3.5 bg-[#FFFDFB] border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-500">Terima kasih telah berbelanja di PasarKita!</div>
                    <div class="flex items-center justify-between sm:justify-end gap-3">
                        <div class="text-right mr-1">
                            <span class="text-[11px] text-slate-500">Total Pesanan:</span>
                            <span class="text-base font-extrabold text-shopee ml-1 tabular-nums">Rp 698.000</span>
                        </div>
                        <a href="../produk/show.blade.php"
                            class="px-4 py-2 rounded-md bg-shopee hover:bg-shopee-dark text-white text-xs font-bold transition">Beli
                            Lagi</a>
                    </div>
                </div>
            </article>

            {{-- Pesanan 4: Dibatalkan --}}
            <article data-status="dibatalkan"
                class="order-card reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden opacity-85">
                <div
                    class="px-4 sm:px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-bold text-slate-900">PasarKita Home</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500 tabular-nums">#PK-1008</span>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70">Dibatalkan</span>
                </div>
                <div class="p-4 sm:p-5 flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-[#ECFDF5] shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full">
                            <rect width="120" height="120" fill="#ECFDF5" />
                            <rect x="46" y="32" width="28" height="64" rx="7" fill="#0F766E" />
                            <rect x="48" y="24" width="24" height="11" rx="3" fill="#1E293B" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">Tumbler Stainless Vacuum
                            500ml Insulated Tahan Panas</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Warna: Teal • Qty: 1 • 04 Des 2026</p>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-slate-700 tabular-nums shrink-0">Rp
                        129.000</span>
                </div>
                <div
                    class="px-4 sm:px-5 py-3.5 bg-[#FFFDFB] border-t border-slate-100 flex items-center justify-between gap-3">
                    <span class="text-xs text-slate-500">Dibatalkan oleh pembeli</span>
                    <a href="../produk/show.blade.php"
                        class="px-4 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">Beli
                        Lagi</a>
                </div>
            </article>
        </div>

        <div id="orderEmpty" class="hidden bg-white rounded-xl border border-slate-200/70 p-12 text-center">
            <p class="text-sm font-bold text-slate-800">Belum ada pesanan pada status ini</p>
            <p class="text-xs text-slate-500 mt-1">Pesananmu akan muncul di sini setelah checkout selesai.</p>
        </div>
    </main>
    {{-- @endsection --}}

    {{-- Toast Feedback --}}
    <div id="orderActionToast"
        class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-slate-900 text-white text-xs sm:text-sm font-medium px-5 py-2.5 rounded-full shadow-lg opacity-0 pointer-events-none transition-all duration-300">
        Aksi berhasil diproses!
    </div>

    {{-- Bottom Nav Mengambang --}}
    <nav aria-label="Navigasi Utama"
        class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-[0_10px_30px_rgba(15,23,42,0.12)] rounded-2xl px-2 py-1.5 flex items-center justify-center gap-1 sm:gap-2">
        <a href="../home.blade.php"
            class="flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-slate-600 hover:text-shopee hover:bg-shopee-soft/60 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span class="text-[10px] sm:text-[11px] font-medium mt-0.5">Katalog</span>
        </a>
        <a href="../keranjang/index.blade.php"
            class="flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-slate-600 hover:text-shopee hover:bg-shopee-soft/60 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
            </svg>
            <span class="text-[10px] sm:text-[11px] font-medium mt-0.5">Keranjang</span>
        </a>
        <a href="index.blade.php"
            class="flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-shopee bg-shopee-soft transition-all active:scale-95">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd"
                    d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z"
                    clip-rule="evenodd" />
            </svg>
            <span class="text-[10px] sm:text-[11px] font-semibold mt-0.5">Pesanan</span>
        </a>
        <a href="../auth/login.blade.php"
            class="flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-slate-600 hover:text-shopee hover:bg-shopee-soft/60 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            <span class="text-[10px] sm:text-[11px] font-medium mt-0.5">Akun</span>
        </a>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'), i * 55));

            const tabs = document.querySelectorAll('.status-tab');
            const cards = document.querySelectorAll('.order-card');
            const searchInput = document.getElementById('searchOrder');
            const emptyEl = document.getElementById('orderEmpty');
            const toast = document.getElementById('orderActionToast');
            let currentStatus = 'semua';

            function filterOrders() {
                const q = (searchInput.value || '').trim().toLowerCase();
                let count = 0;
                cards.forEach(card => {
                    const matchStatus = currentStatus === 'semua' || card.dataset.status === currentStatus;
                    const matchQ = !q || card.innerText.toLowerCase().includes(q);
                    const show = matchStatus && matchQ;
                    card.classList.toggle('hidden', !show);
                    if (show) count++;
                });
                emptyEl.classList.toggle('hidden', count > 0);
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    currentStatus = tab.dataset.status;
                    tabs.forEach(t => {
                        const active = t === tab;
                        t.className = active
                            ? 'status-tab px-5 py-3.5 border-b-2 border-shopee text-shopee font-bold transition whitespace-nowrap'
                            : 'status-tab px-5 py-3.5 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium transition whitespace-nowrap';
                    });
                    filterOrders();
                });
            });

            searchInput.addEventListener('input', filterOrders);

            document.querySelectorAll('.toast-trigger').forEach(btn => {
                btn.addEventListener('click', () => {
                    toast.textContent = btn.textContent.trim() === 'Pesanan Diterima'
                        ? 'Terima kasih! Pesanan dikonfirmasi selesai.'
                        : 'Membuka ruang chat dengan penjual...';
                    toast.classList.remove('opacity-0', 'pointer-events-none');
                    setTimeout(() => toast.classList.add('opacity-0', 'pointer-events-none'), 2400);
                });
            });
        });
    </script>
</body>

</html>