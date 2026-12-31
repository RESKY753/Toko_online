@extends('layouts.app')

@section('content')
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 space-y-6 flex-1">

        <!-- Header -->
        <section
            class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold uppercase tracking-wider">
                    Arsip • PasarKita
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">
                    Produk Diarsipkan
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Produk di sini tidak tampil di halaman belanja, tapi riwayat pesanan tetap aman.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('indexSeller') }}"
                    class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </section>

        <!-- Daftar Produk Arsip -->
        <section class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Daftar Arsip</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Total {{ count($produks) }} produk sedang diarsipkan</p>
                </div>
            </div>

            <hr class="my-4 border-slate-200">

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
                @forelse($produks as $item)
                    @php
    $gambar = $item['gambar'] ?? '';
    $srcGambar =
        $gambar !== ''
        ? (str_starts_with($gambar, 'http')
            ? $gambar
            : 'http://localhost:8080/' . ltrim($gambar, '/'))
        : '';
                    @endphp

                    <div
                        class="group bg-white rounded-xl border border-slate-200/80 shadow-xs flex flex-col overflow-hidden opacity-95 hover:opacity-100 transition">
                        <div class="relative aspect-square bg-slate-100 overflow-hidden flex items-center justify-center">
                            @if ($srcGambar !== '')
                                <img src="{{ $srcGambar }}" alt="{{ $item['nama_produk'] ?? 'Produk' }}"
                                    class="w-full h-full object-cover grayscale-[40%]"
                                    onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                            @endif
                            <span class="text-slate-400 text-xs font-medium {{ $srcGambar !== '' ? 'hidden' : '' }}">
                                Foto Produk
                            </span>
                            <span
                                class="absolute top-2 left-2 px-2 py-0.5 rounded bg-slate-700 text-white text-[10px] font-bold">Diarsipkan</span>
                        </div>
                        <div class="p-3 flex flex-col flex-1 justify-between gap-3">
                            <div>
                                <h3 class="text-[13px] font-semibold text-slate-800 line-clamp-2 leading-snug">
                                    {{ $item['nama_produk'] }}
                                </h3>
                                <p class="text-[15px] font-extrabold text-slate-600 mt-1 tabular-nums">
                                    Rp.{{ number_format($item['harga'], 0, ',', '.') }}
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Stok: <span class="font-semibold text-slate-700">{{ $item['stok'] }}</span>
                                </p>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <button type="button"
                                    onclick="bukaModalPulihkan('{{ route('produkPulihkan', $item['id']) }}', '{{ addslashes($item['nama_produk'] ?? 'produk ini') }}')"
                                    class="w-full h-8 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold flex items-center justify-center transition active:scale-[0.97]">
                                    Pulihkan Produk
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center space-y-2">
                        <p class="text-sm font-bold text-slate-700">Belum ada produk yang diarsipkan</p>
                        <p class="text-xs text-slate-500">Produk yang kamu arsipkan dari dashboard akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <!-- ================================================================
                 MODAL ALERT KONFIRMASI PULIHKAN PRODUK (DENGAN ANIMASI)
                 ================================================================ -->
    <div id="modalPulihkan" role="dialog" aria-modal="true"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-300 ease-out">

        <!-- Kotak Modal -->
        <div id="modalPulihkanCard"
            class="relative z-10 w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 text-center space-y-4 opacity-0 scale-90 translate-y-4 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">

            <!-- Ikon Animasi Pulse Halus -->
            <div
                class="mx-auto w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/70 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </div>

            <div class="space-y-1.5">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Pulihkan Produk?</h3>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Produk <strong id="namaProdukPulihkan" class="text-slate-800">produk ini</strong> akan diaktifkan
                    kembali
                    dan tampil di halaman belanja PasarKita.
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="grid grid-cols-2 gap-2.5 pt-2">
                <button id="btnBatalPulihkan" type="button" onclick="tutupModalPulihkan()"
                    class="h-10 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed text-slate-700 text-xs sm:text-sm font-semibold transition active:scale-[0.98]">
                    Batal
                </button>

                <form id="formPulihkanProduk" method="POST" action="#">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="aktif">
                    <button id="btnSubmitPulihkan" type="submit"
                        class="w-full h-10 rounded-lg bg-emerald-600 hover:bg-emerald-700 disabled:bg-emerald-400 disabled:cursor-not-allowed text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] flex items-center justify-center gap-2">
                        Ya, Pulihkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modalPulihkan = document.getElementById('modalPulihkan');
        const modalPulihkanCard = document.getElementById('modalPulihkanCard');
        const formPulihkanProduk = document.getElementById('formPulihkanProduk');
        const namaProdukPulihkan = document.getElementById('namaProdukPulihkan');

        function bukaModalPulihkan(urlAction, namaProduk) {
            formPulihkanProduk.action = urlAction;
            namaProdukPulihkan.textContent = namaProduk;

            // Tampilkan backdrop + jalankan animasi masuk (fade + scale + slide up)
            modalPulihkan.classList.remove('opacity-0', 'pointer-events-none');
            modalPulihkanCard.classList.remove('opacity-0', 'scale-90', 'translate-y-4');
        }

        function tutupModalPulihkan() {
            // Jalankan animasi keluar dulu
            modalPulihkan.classList.add('opacity-0', 'pointer-events-none');
            modalPulihkanCard.classList.add('opacity-0', 'scale-90', 'translate-y-4');
        }

        // Tutup saat klik area gelap di luar kotak modal
        modalPulihkan.addEventListener('click', (e) => {
            if (e.target === modalPulihkan) tutupModalPulihkan();
        });

        // Tutup saat tekan tombol Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modalPulihkan.classList.contains('pointer-events-none')) {
                tutupModalPulihkan();
            }
        });

        const btnSubmitPulihkan = document.getElementById('btnSubmitPulihkan');
            const btnBatalPulihkan = document.getElementById('btnBatalPulihkan');

            formPulihkanProduk.addEventListener('submit', () => {
                btnSubmitPulihkan.disabled = true;
                btnBatalPulihkan.disabled = true;
                btnSubmitPulihkan.innerHTML = `
        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        Memproses...
    `;
            });
    </script>
@endsection
