@extends('layouts.app')

@section('content')
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 space-y-6 flex-1">

        <!-- ================================================================
                                                         1. HEADER SELAMAT DATANG SELLER
                                                         ================================================================ -->
        <section
            class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-shopee-soft text-shopee text-[11px] font-bold uppercase tracking-wider">
                    Seller Center • PasarKita
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">
                    Dashboard Toko Kamu
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Pantau performa penjualan dan kelola katalog produkmu dari satu tempat.
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="#"
                    class="inline-flex items-center justify-center h-10 px-4 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                    Lihat Pesanan
                </a>
            </div>
        </section>

        <!-- ================================================================
                                                         2. RINGKASAN STATISTIK TOKO (4 KARTU)
                                                         ================================================================ -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            {{-- Total Produk --}}
            <div
                class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Produk</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ count($produks) }}</p>
                    <p class="text-[11px] text-emerald-600 font-medium mt-1">10 Aktif • 2 Stok Menipis</p>
                </div>
                <span class="w-10 h-10 rounded-lg bg-orange-50 text-shopee flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </span>
            </div>

            {{-- Perlu Dikirim --}}
            <div
                class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Perlu Dikirim</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $perlu_dikirim }}</p>
                    <p class="text-[11px] text-amber-600 font-medium mt-1">Segera proses hari ini</p>
                </div>
                <span class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
                    </svg>
                </span>
            </div>

            {{-- Pesanan Selesai --}}
            <div
                class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Pesanan Selesai</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $selesai }}</p>
                    <p class="text-[11px] text-emerald-600 font-medium mt-1">+12% bulan ini</p>
                </div>
                <span class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>

            {{-- Pendapatan --}}
            <div
                class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total Pendapatan</p>
                    <p class="text-lg sm:text-2xl font-extrabold text-shopee mt-1 tabular-nums">Rp 3,2jt</p>
                    <p class="text-[11px] text-slate-500 font-medium mt-1">Akumulasi bersih</p>
                </div>
                <span class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75" />
                    </svg>
                </span>
            </div>
        </section>

        <!-- ================================================================
                                                         3. SECTION KELOLA PRODUK (HEADER KIRI/KANAN + HR + KOTAK PRODUK)
                                                         ================================================================ -->
        <section class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6">

            {{-- Baris di ATAS HR: Kiri "Kelola Produk", Kanan "Tambah Produk" --}}
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Kelola Produk</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar produk yang tampil di toko PasarKita kamu</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('produkArsip') }}"
                        class="inline-flex items-center gap-1.5 h-9 sm:h-10 px-3.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        Arsip Produk
                    </a>
                    <a href="{{ route('produkCreate') }}"
                        class="inline-flex items-center gap-1.5 h-9 sm:h-10 px-4 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Produk
                    </a>
                </div>
            </div>

            {{-- Garis HR Pemisah --}}
            <hr class="my-4 border-slate-200">

            {{-- Baris Filter / Pencarian Kecil (Opsional) --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div class="relative w-full sm:max-w-xs">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="text" placeholder="Cari nama produk..."
                        class="w-full h-9 pl-9 pr-3 rounded-lg bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 focus:bg-white focus:outline-none focus:border-shopee">
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-3 py-1.5 rounded-full bg-shopee text-white font-semibold">Semua (12)</span>
                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 font-medium">Aktif (10)</span>
                    <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 font-medium">Habis (2)</span>
                </div>
            </div>

            {{-- Grid Kotak Produk di BAWAH HR --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">

                @forelse($produks as $item)
                                    @php
                    $gambar = $item['gambar'] ?? 'gambar tidak ada';
                    $srcGambar =
                        $gambar !== ''
                        ? (str_starts_with($gambar, 'http')
                            ? $gambar
                            : 'http://localhost:8080/' . ltrim($gambar, '/'))
                        : '';
                    $idEnkripsi = \Illuminate\Support\Facades\Crypt::encryptString($item['id']);
                                    @endphp
                                    @if (!$item['stok'] <= 5)
                                        {{-- Kotak Produk 1 --}}
                                        <div
                                            class="group bg-white rounded-xl border border-slate-200/80 hover:border-shopee shadow-xs hover:shadow-md transition-all flex flex-col overflow-hidden">
                                            <div
                                                class="relative aspect-square bg-slate-100 overflow-hidden flex items-center justify-center">
                                                @if ($srcGambar !== '')
                                                    <img src="{{ $srcGambar }}" alt="{{ $produk['nama_produk'] ?? 'Produk' }}"
                                                        class="w-full h-full object-cover"
                                                        onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                                                @endif

                                                <span class="text-slate-400 text-xs font-medium {{ $srcGambar !== '' ? 'hidden' : '' }}">
                                                    Foto Produk
                                                </span>
                                                <span
                                                    class="absolute top-2 left-2 px-2 py-0.5 rounded bg-emerald-500 text-white text-[10px] font-bold">Aktif</span>
                                            </div>
                                            <div class="p-3 flex flex-col flex-1 justify-between gap-3">
                                                <div>
                                                    <h3 class="text-[13px] font-semibold text-slate-800 line-clamp-2 leading-snug">
                                                        {{ $item['nama_produk'] }}
                                                    </h3>
                                                    <p class="text-[15px] font-extrabold text-shopee mt-1 tabular-nums">
                                        Rp{{ number_format($item['harga'] ?? 0, 0, ',', '.') }}</p>
                                                    <p class="text-[11px] text-slate-500 mt-0.5">Stok: <span
                                                            class="font-semibold text-slate-700">{{ $item['stok'] }}</span> • Terjual</p>
                                                </div>
                                                <div class="grid grid-cols-2 gap-1.5 pt-2 border-t border-slate-100">
                                                    <a href="{{ route('produk.edit', $idEnkripsi) }}"
                                                        class="h-8 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 text-[11px] font-bold flex items-center justify-center transition">
                                                        Edit
                                                    </a>
                                                    <button type="button"
                                                        onclick="bukaModalHapus('{{ route('produkDelete', $item['id']) }}', '{{ addslashes($item['nama_produk'] ?? 'produk ini') }}')"
                                                        class="h-8 rounded-md bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold flex items-center justify-center transition">
                                                        Arsipkan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Kotak Produk 3 (Contoh Stok Menipis) --}}
                                        <div
                                            class="group bg-white rounded-xl border border-slate-200/80 hover:border-shopee shadow-xs hover:shadow-md transition-all flex flex-col overflow-hidden">
                                            <div
                                                class="relative aspect-square bg-slate-100 overflow-hidden flex items-center justify-center">
                                                <span class="text-slate-400 text-xs font-medium">Foto Produk</span>
                                                <span
                                                    class="absolute top-2 left-2 px-2 py-0.5 rounded bg-amber-500 text-white text-[10px] font-bold">Menipis</span>
                                            </div>
                                            <div class="p-3 flex flex-col flex-1 justify-between gap-3">
                                                <div>
                                                    <h3 class="text-[13px] font-semibold text-slate-800 line-clamp-2 leading-snug">
                                                        {{ $item['nama_produk'] }}
                                                    </h3>
                                                    <p class="text-[15px] font-extrabold text-shopee mt-1 tabular-nums">
                                                        Rp.{{ $item['harga'] }}</p>
                                                    <p class="text-[11px] text-slate-500 mt-0.5">Stok: <span
                                                            class="font-semibold text-amber-600">{{ $item['stok'] }}</span> • Terjual </p>
                                                </div>
                                                <div class="grid grid-cols-2 gap-1.5 pt-2 border-t border-slate-100">
                                                    <a href="{{ route('produk.edit', $idEnkripsi) }}"
                                                        class="h-8 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 text-[11px] font-bold flex items-center justify-center transition">
                                                        Edit
                                                    </a>
                                                    <button type="button"
                                                        onclick="bukaModalHapus('{{ route('produkDelete', $item['id']) }}', '{{ addslashes($item['nama_produk'] ?? 'produk ini') }}')"
                                                        class="h-8 rounded-md bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold flex items-center justify-center transition">
                                                        Arsipkan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                @empty
                    {{-- Kotak Produk 4 --}}
                    <div
                        class="group bg-white rounded-xl border border-slate-200/80 hover:border-shopee shadow-xs hover:shadow-md transition-all flex flex-col overflow-hidden">
                        <div class="relative aspect-square bg-slate-100 overflow-hidden flex items-center justify-center">
                            <span class="text-slate-400 text-xs font-medium">Foto Produk</span>
                            <span
                                class="absolute top-2 left-2 px-2 py-0.5 rounded bg-emerald-500 text-white text-[10px] font-bold">Aktif</span>
                        </div>
                        <div class="p-3 flex flex-col flex-1 justify-between gap-3">
                            <div>
                                <h3 class="text-[13px] font-semibold text-slate-800 line-clamp-2 leading-snug">
                                    Lampu Meja Belajar LED Warm White
                                </h3>
                                <p class="text-[15px] font-extrabold text-shopee mt-1 tabular-nums">Rp 89.000</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Stok: <span
                                        class="font-semibold text-slate-700">20</span> • Terjual 41</p>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5 pt-2 border-t border-slate-100">
                                <a href="#"
                                    class="h-8 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-700 text-[11px] font-bold flex items-center justify-center transition">
                                    Edit
                                </a>

                            </div>
                        </div>
                    </div>
                @endforelse
                {{-- Kotak Shortcut Tambah Produk Baru --}}
                <a href="#"
                    class="rounded-xl border-2 border-dashed border-slate-200 hover:border-shopee hover:bg-shopee-soft/40 p-6 flex flex-col items-center justify-center text-center gap-2 transition min-h-[240px]">
                    <span class="w-11 h-11 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </span>
                    <span class="text-xs sm:text-sm font-bold text-slate-700">Tambah Produk</span>
                    <span class="text-[11px] text-slate-400">Klik untuk upload produk baru</span>
                </a>

            </div>
        </section>
    </main>
    <!-- Modal Konfirmasi Arsipkan Produk -->
    <div id="modalHapus" role="dialog" aria-modal="true"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-300 ease-out">

        <!-- Kotak Modal -->
        <div id="modalHapusCard"
            class="relative z-10 w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 text-center space-y-4 opacity-0 scale-90 translate-y-4 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
            <!-- Ikon Peringatan -->
            <div
                class="mx-auto w-14 h-14 rounded-full bg-red-50 text-red-600 ring-8 ring-red-50/70 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </div>

            <div class="space-y-1.5">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Arsipkan Produk?</h3>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Produk <strong id="namaProdukHapus" class="text-slate-800">produk ini</strong> akan dipindahkan ke
                    arsip
                    dan tidak tampil di halaman belanja.
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="grid grid-cols-2 gap-2.5 pt-2">
                <button type="button" onclick="tutupModalHapus()"
                    class="h-10 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition active:scale-[0.98]">
                    Batal
                </button>

                <form id="formHapusProduk" method="post" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" value="nonaktif" name="status">
                    <button id="btnSubmitHapus" type="submit"
                        class="w-full h-10 rounded-lg bg-red-600 hover:bg-red-700 disabled:bg-red-400 disabled:cursor-not-allowedp text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] flex items-center justify-center gap-2">
                        Ya, Arsipkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modalHapus = document.getElementById('modalHapus');
        const modalHapusCard = document.getElementById('modalHapusCard');
        const formHapusProduk = document.getElementById('formHapusProduk');
        const namaProdukHapus = document.getElementById('namaProdukHapus');

        function bukaModalHapus(urlAction, namaProduk) {
            formHapusProduk.action = urlAction;
            namaProdukHapus.textContent = namaProduk;

            // Jalankan animasi masuk (fade + scale + slide up)
            modalHapus.classList.remove('opacity-0', 'pointer-events-none');
            modalHapusCard.classList.remove('opacity-0', 'scale-90', 'translate-y-4');
        }

        function tutupModalHapus() {
            // Jalankan animasi keluar
            modalHapus.classList.add('opacity-0', 'pointer-events-none');
            modalHapusCard.classList.add('opacity-0', 'scale-90', 'translate-y-4');
        }

        const btnSubmitHapus = document.getElementById('btnSubmitHapus');

        formHapusProduk.addEventListener('submit', () => {
            btnSubmitHapus.disabled = true;
            btnSubmitHapus.innerHTML = `
        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        Memproses...
    `;
        });

        // Tutup modal saat klik area gelap di luar kotak
        modalHapus.addEventListener('click', (e) => {
            if (e.target === modalHapus) tutupModalHapus();
        });

        // Tutup modal kalau tekan tombol Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modalHapus.classList.contains('pointer-events-none')) {
                tutupModalHapus();
            }
        });
    </script>
@endsection
