@extends('layouts.app')
@section('content')
    @php
        $produk = $pesanan['produk'] ?? [];
        $user = $pesanan['user'] ?? [];
        $status = strtolower($pesanan['status'] ?? 'sedang dikemas');
        $paymentStatus = strtolower($pesanan['payment_status'] ?? 'pending');
        $gambarProduk = $produk['gambar'] ?? $produk['image'] ?? null;

        // Urutan tahapan status untuk progress bar sederhana
        $steps = ['sedang dikemas', 'dikirim', 'pesanan sampai', 'pesanan selesai'];
        $currentStep = array_search($status, $steps);
        if ($status === 'di gudang' || $status === 'sedang diantar') {
            $currentStep = 1;
        }
    @endphp

    <main class="max-w-4xl w-full mx-auto px-3 sm:px-6 py-5 space-y-4 flex-1">
        <!-- Header Navigasi Kembali -->
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('akun.index', ['status' => 'semua']) }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-shopee transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Pesanan Saya
            </a>
            <span class="text-xs font-medium text-slate-500 tabular-nums">
                No. Pesanan: <strong class="text-slate-800">#{{ $pesanan['order_id'] ?? '-' }}</strong>
            </span>
        </div>

        <!-- Kartu Status Pesanan -->
        <section class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
            <div
                class="bg-gradient-to-r from-[#EE4D2D] via-[#F65B33] to-[#FF7B47] px-5 py-4 text-white flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/85 font-semibold">Status Pesanan</p>
                    <h1 class="text-lg font-extrabold mt-0.5">{{ ucfirst($status) }}</h1>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/20 backdrop-blur-xs">
                    Pembayaran: {{ strtoupper($paymentStatus) }}
                </span>
            </div>

            <!-- Timeline / Progress Status -->
            @if ($status !== 'pesanan direturn')
                <div class="p-5 grid grid-cols-4 gap-2 text-center">
                    @foreach ([
                            ['label' => 'Dikemas', 'idx' => 0],
                            ['label' => 'Dikirim', 'idx' => 1],
                            ['label' => 'Sampai', 'idx' => 2],
                            ['label' => 'Selesai', 'idx' => 3],
                        ] as $step)
                        @php
                            $done = $currentStep !== false && $currentStep >= $step['idx'];
                        @endphp
                        <div class="flex flex-col items-center gap-1.5">
                            <div
                                class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 transition {{ $done ? 'bg-shopee border-shopee text-white' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                                @if ($done)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                @else
                                    {{ $step['idx'] + 1 }}
                                @endif
                            </div>
                            <span class="text-[11px] font-semibold {{ $done ? 'text-shopee' : 'text-slate-400' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Kartu Alamat Pengiriman -->
        <section class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
            <div class="shopee-envelope-line"></div>
            <div class="p-5 space-y-1.5">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-shopee" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    Alamat Pengiriman
                </h2>
                <p class="text-xs sm:text-sm font-semibold text-slate-800 pt-1">
                    {{ $user['username'] ?? 'Penerima' }}
                    <span class="font-normal text-slate-500 ml-1 tabular-nums">{{ $user['no_hp'] ?? '-' }}</span>
                </p>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $pesanan['alamat'] ?? $user['alamat'] ?? '-' }}
                </p>
            </div>
        </section>

        <!-- Kartu Detail Produk -->
        <section class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-2 text-xs">
                <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                <span class="font-bold text-slate-900">PasarKita Official Store</span>
            </div>

            <div class="p-5 flex items-center gap-4">
                <div
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg bg-slate-100 border border-slate-200/70 overflow-hidden shrink-0 flex items-center justify-center">
                    @if ($gambarProduk)
                        <img src="{{ str_starts_with($gambarProduk, 'http') ? $gambarProduk : 'http://localhost:8080/' . ltrim($gambarProduk, '/') }}"
                            alt="{{ $produk['nama_produk'] ?? 'Produk' }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    @endif
                </div>

                <div class="flex-1 min-w-0">
                    <h3 class="text-sm sm:text-base font-semibold text-slate-900">
                        {{ $produk['nama_produk'] ?? 'Produk Pesanan' }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Jumlah: {{ $pesanan['qty'] ?? 1 }}x
                    </p>
                </div>

                <div class="text-right shrink-0">
                    <p class="text-xs text-slate-400">Subtotal</p>
                    <p class="text-sm sm:text-base font-extrabold text-shopee tabular-nums">
                        Rp {{ number_format((int) ($pesanan['total'] ?? 0), 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Rincian Pembayaran -->
            <div class="px-5 py-4 bg-slate-50/70 border-t border-slate-100 space-y-2 text-xs sm:text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Tanggal Pesanan</span>
                    <span class="tabular-nums">
                        {{ !empty($pesanan['created_at'])
        ? \Carbon\Carbon::parse($pesanan['created_at'])->locale('id')->translatedFormat('d F Y, H:i')
        : '-' }}
                    </span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Status Pembayaran</span>
                    <span class="font-semibold text-slate-800">{{ ucfirst($paymentStatus) }}</span>
                </div>
                <div class="pt-2 border-t border-slate-200/70 flex justify-between items-center">
                    <span class="font-bold text-slate-900">Total Pembayaran</span>
                    <span class="text-lg font-extrabold text-shopee tabular-nums">
                        Rp {{ number_format((int) ($pesanan['total'] ?? 0), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </section>
    </main>
@endsection