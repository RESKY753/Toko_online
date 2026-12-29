@extends('layouts.app')

@section('content')
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 space-y-5 flex-1">

        <!-- Header + Tombol Kembali -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="#"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-shopee transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Pesanan Masuk</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Cek status pembayaran sebelum memproses pengiriman
                    barang.</p>
            </div>

            <!-- Filter Status Cepat -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar text-xs">
                <button type="button" class="shrink-0 px-3.5 py-2 rounded-full bg-shopee text-white font-semibold">Semua
                    (3)</button>
                <button type="button"
                    class="shrink-0 px-3.5 py-2 rounded-full bg-white border border-slate-200 text-slate-600 font-medium hover:border-red-300 hover:text-red-600 transition">Belum
                    Dibayar (1)</button>
                <button type="button"
                    class="shrink-0 px-3.5 py-2 rounded-full bg-white border border-slate-200 text-slate-600 font-medium hover:border-emerald-300 hover:text-emerald-600 transition">Sudah
                    Dibayar (1)</button>
                <button type="button"
                    class="shrink-0 px-3.5 py-2 rounded-full bg-white border border-slate-200 text-slate-600 font-medium hover:border-sky-300 hover:text-sky-600 transition">Dikirim
                    (1)</button>
            </div>
        </div>

        <!-- Banner Peringatan Umum di Atas Daftar Pesanan -->
        <div
            class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex items-start gap-3 text-xs sm:text-sm text-amber-900">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            <p>
                <span class="font-bold">Perhatian:</span> Jangan pernah mengirim produk untuk pesanan yang berstatus
                <span class="font-bold text-red-700">Belum Dibayar</span>. Tunggu hingga status berubah menjadi
                <span class="font-bold text-emerald-700">Sudah Dibayar</span>.
            </p>
        </div>

        <!-- Daftar Kartu Pesanan -->
        <div class="space-y-4">

            <!-- ================================================================
                     CONTOH 1: BELUM DIBAYAR (ADA PERINGATAN JANGAN KIRIM PRODUK)
                     ================================================================ -->
            <div class="bg-white rounded-xl border border-red-200 shadow-xs overflow-hidden">
                <!-- Header Pesanan -->
                <div
                    class="px-5 py-3.5 bg-red-50/60 border-b border-red-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                        <span class="font-bold text-slate-900">Order #PK-1798085355-11</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600">Pembeli: <strong class="text-slate-800">Budi Santoso</strong></span>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-[11px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        Belum Dibayar
                    </span>
                </div>

                <!-- Peringatan Khusus Belum Dibayar -->
                <div
                    class="mx-5 mt-4 px-3.5 py-2.5 rounded-lg bg-red-50 border border-red-200 flex items-center gap-2.5 text-xs text-red-800">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <span><strong>JANGAN KIRIM PRODUK!</strong> Pembeli belum menyelesaikan pembayaran.</span>
                </div>

                <!-- Isi Produk -->
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div
                            class="w-16 h-16 rounded-lg bg-slate-100 shrink-0 flex items-center justify-center text-[10px] text-slate-400 font-medium">
                            Foto
                        </div>
                        <div class="min-w-0 space-y-1">
                            <h3 class="text-sm font-semibold text-slate-900 truncate">Headphone Bluetooth ANC Wireless</h3>
                            <p class="text-xs text-slate-500">1 barang × Rp 249.000</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1">
                                Alamat: Jl. Merdeka No. 12, Cimahi Tengah, Jawa Barat
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                        <div class="text-left sm:text-right">
                            <p class="text-[11px] text-slate-500">Total Tagihan</p>
                            <p class="text-base font-extrabold text-slate-900 tabular-nums">Rp 250.000</p>
                        </div>
                        <!-- Tombol Kirim Dikunci -->
                        <button type="button" disabled
                            class="h-9 px-4 rounded-lg bg-slate-200 text-slate-500 text-xs font-bold cursor-not-allowed">
                            Menunggu Pembayaran
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================================================================
                     CONTOH 2: SUDAH DIBAYAR (SIAP DIKIRIM)
                     ================================================================ -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div
                    class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                        <span class="font-bold text-slate-900">Order #PK-1798084102-07</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600">Pembeli: <strong class="text-slate-800">Siti Rahma</strong></span>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Sudah Dibayar • Perlu Dikirim
                    </span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div
                            class="w-16 h-16 rounded-lg bg-slate-100 shrink-0 flex items-center justify-center text-[10px] text-slate-400 font-medium">
                            Foto
                        </div>
                        <div class="min-w-0 space-y-1">
                            <h3 class="text-sm font-semibold text-slate-900 truncate">Jam Tangan Minimalis Strap Kulit</h3>
                            <p class="text-xs text-slate-500">2 barang × Rp 185.000</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1">
                                Alamat: Jl. Raya Gadobangkong No. 45, Bandung Barat
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                        <div class="text-left sm:text-right">
                            <p class="text-[11px] text-slate-500">Total Pembayaran</p>
                            <p class="text-base font-extrabold text-shopee tabular-nums">Rp 371.000</p>
                        </div>
                        <button type="button"
                            class="h-9 px-4 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-xs font-bold shadow-xs transition active:scale-95">
                            Kirim Produk
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================================================================
                     CONTOH 3: SEDANG DIKIRIM
                     ================================================================ -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div
                    class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                        <span class="font-bold text-slate-900">Order #PK-1798079921-03</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600">Pembeli: <strong class="text-slate-800">Andi Wijaya</strong></span>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-100 text-sky-700 text-[11px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span>
                        Sedang Dikirim
                    </span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div
                            class="w-16 h-16 rounded-lg bg-slate-100 shrink-0 flex items-center justify-center text-[10px] text-slate-400 font-medium">
                            Foto
                        </div>
                        <div class="min-w-0 space-y-1">
                            <h3 class="text-sm font-semibold text-slate-900 truncate">Lampu Meja Belajar LED Warm White</h3>
                            <p class="text-xs text-slate-500">1 barang × Rp 89.000</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1">
                                Alamat: Jl. Dago No. 88, Kota Bandung
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                        <div class="text-left sm:text-right">
                            <p class="text-[11px] text-slate-500">Total Pembayaran</p>
                            <p class="text-base font-extrabold text-slate-900 tabular-nums">Rp 90.000</p>
                        </div>
                        <span class="text-xs font-semibold text-sky-700">Dalam Perjalanan</span>
                    </div>
                </div>
            </div>

        </div>

    </main>
@endsection