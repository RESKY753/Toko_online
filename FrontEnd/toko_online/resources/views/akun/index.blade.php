{{-- Mewarisi kerangka utama halaman dari resources/views/layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Membuka blok konten utama yang akan disuntikkan ke @yield('content') di layout --}}
@section('content')
    {{-- Blok logika PHP untuk menyiapkan status aktif dan menghitung jumlah pesanan per tab --}}
    @php
                $isAdmin = session('role') === 'admin';
        // Jika admin, abaikan query ?status= agar tidak pernah membuka panel pesanan
        $activeStatus = $isAdmin ? null : request('status');

        // Mengambil sumber data pesanan: prioritaskan $allPesanans (sebelum difilter) jika dikirim controller, fallback $pesanans
            $sumberPesanan = collect($allPesanans ?? ($pesanans ?? []));

        // Hitung jumlah pesanan "Belum Dibayar" (pending dan belum dibatalkan manual/otomatis)
        $countBelumDibayar = $statusCounts['belum dibayar'] ?? $sumberPesanan->filter(function ($p) {
            $paymentStatus = strtolower(trim($p['payment_status'] ?? ''));
            $status = strtolower(trim($p['status'] ?? ''));
            return ($p['_is_pending'] ?? false) || ($paymentStatus === 'pending' && !($p['_is_auto_canceled'] ?? false) &&
                $status !== 'dibatalkan');
        })->count();

        // Hitung jumlah pesanan "Sedang Dikemas" (sudah dibayar, tidak batal, dan statusnya masih dikemas/kosong)
        $countDikemas = $statusCounts['sedang dikemas'] ?? $sumberPesanan->filter(function ($p) {
            $paymentStatus = strtolower(trim($p['payment_status'] ?? ''));
            $status = strtolower(trim($p['status'] ?? ''));
            $isPending = ($p['_is_pending'] ?? false) || $paymentStatus === 'pending';
            $isCanceled = ($p['_is_auto_canceled'] ?? false) || $status === 'dibatalkan' || in_array(
                $paymentStatus,
                ['failed', 'expired']
            );
            return !$isPending && !$isCanceled && in_array($status, ['sedang dikemas', 'dikemas', '']);
        })->count();

        // Hitung jumlah pesanan "Dikirim" (sudah dibayar, tidak batal, dan sedang dalam perjalanan atau sudah sampai)
        $countDikirim = $statusCounts['dikirim'] ?? $sumberPesanan->filter(function ($p) {
            $paymentStatus = strtolower(trim($p['payment_status'] ?? ''));
            $status = strtolower(trim($p['status'] ?? ''));
            $isPending = ($p['_is_pending'] ?? false) || $paymentStatus === 'pending';
            $isCanceled = ($p['_is_auto_canceled'] ?? false) || $status === 'dibatalkan' || in_array(
                $paymentStatus,
                ['failed', 'expired']
            );
            return !$isPending && !$isCanceled && in_array($status, ['dikirim', 'di gudang', 'sedang diantar', 'pesanan
                sampai']);
        })->count();
    @endphp

    {{-- Kontainer utama halaman akun dengan lebar maksimal 6xl --}}
    <main class="max-w-6xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-5 flex-1">

        {{-- KARTU RINGKASAN AKUN + STATUS PESANAN CEPAT --}}
        <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
            {{-- Header gradasi oranye berisi avatar dan info singkat pengguna --}}
            <div class="bg-gradient-to-r from-[#EE4D2D] via-[#F65B33] to-[#FF7B47] px-5 sm:px-6 py-5 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        {{-- Wadah foto avatar bulat + titik hijau status akun aktif --}}
                        <div class="relative shrink-0">
                            <div id="heroAvatar"
                                class="w-16 h-16 sm:w-18 sm:h-18 rounded-full bg-white text-shopee font-extrabold text-xl flex items-center justify-center shadow-md ring-4 ring-white/25 overflow-hidden">
                                @if (!empty($items['avatar']))
                                    <img id="heroAvatarImg" src="{{ $items['avatar'] }}" alt="Foto Profil"
                                        class="w-full h-full object-cover">
                                @else
                                    <span id="heroAvatarText">{{ strtoupper(substr($items['username'] ?? 'US', 0, 2))
                                        }}</span>
                                @endif
                            </div>
                            <span
                                class="absolute bottom-0.5 right-0.5 w-4 h-4 rounded-full bg-emerald-400 border-2 border-white"
                                title="Akun Aktif"></span>
                        </div>

                        {{-- Informasi username, email, nomor HP, dan tanggal bergabung --}}
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 id="displayUsername"
                                    class="text-lg sm:text-xl font-extrabold tracking-tight truncate">
                                    {{ $items['username'] ?? 'User' }}
                                </h1>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wide bg-white/20 backdrop-blur-xs px-2 py-0.5 rounded-full">
                                    {{ $isAdmin ? 'Admin PasarKita' : 'Member PasarKita' }}
                                </span>
                            </div>
                            <p id="displayEmail" class="text-xs sm:text-sm text-white/90 truncate mt-0.5">
                                {{ $items['email'] ?? '-' }}
                            </p>
                            <p class="text-[11px] text-white/80 mt-1 flex items-center gap-1.5 tabular-nums">
                                <span id="displayPhone">{{ $items['no_hp'] ?? '-' }}</span>
                                <span>•</span>
                                <span>Bergabung
                                    {{ !empty($items['created_at'])
    ? \Carbon\Carbon::parse($items['created_at'])->locale('id')->translatedFormat('d F
                                    Y')
    : '-' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Strip Ringkasan Pesanan (Hanya untuk customer) --}}
            @if (!$isAdmin)
                <div class="grid grid-cols-3 sm:grid-cols-6 divide-x divide-y sm:divide-y-0 divide-slate-100 bg-white">
                    <a href="{{ route('akun.index', ['status' => 'semua']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'semua' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'semua' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'semua' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Semua</span>
                    </a>

                    <a href="{{ route('akun.index', ['status' => 'belum dibayar']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'belum dibayar' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'belum dibayar' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                            </svg>
                            @if ($countBelumDibayar > 0)
                                <span
                                    class="absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">
                                    {{ $countBelumDibayar }}
                                </span>
                            @endif
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'belum dibayar' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Belum
                            Dibayar</span>
                    </a>

                    <a href="{{ route('akun.index', ['status' => 'sedang dikemas']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'sedang dikemas' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'sedang dikemas' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            @if ($countDikemas > 0)
                                <span
                                    class="absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">
                                    {{ $countDikemas }}
                                </span>
                            @endif
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'sedang dikemas' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Dikemas</span>
                    </a>

                    <a href="{{ route('akun.index', ['status' => 'dikirim']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'dikirim' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'dikirim' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                            @if ($countDikirim > 0)
                                <span
                                    class="absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">
                                    {{ $countDikirim }}
                                </span>
                            @endif
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'dikirim' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Dikirim</span>
                    </a>

                    <a href="{{ route('akun.index', ['status' => 'pesanan selesai']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'pesanan selesai' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'pesanan selesai' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'pesanan selesai' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Selesai</span>
                    </a>

                    <a href="{{ route('akun.index', ['status' => 'dibatalkan']) }}"
                        class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 transition border-b-2 {{ $activeStatus === 'dibatalkan' ? 'bg-shopee-soft/70 border-shopee' : 'border-transparent hover:bg-shopee-soft/50' }}">
                        <div
                            class="relative transition {{ $activeStatus === 'dibatalkan' ? 'text-shopee' : 'text-slate-600 group-hover:text-shopee' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] text-center leading-tight {{ $activeStatus === 'dibatalkan' ? 'font-bold text-shopee' : 'font-medium text-slate-700 group-hover:text-shopee' }}">Dibatalkan</span>
                    </a>
                </div>
            @endif
        </section>

        {{-- LAYOUT UTAMA 2 KOLOM: SIDEBAR MENU (kiri 3/12) + PANEL KONTEN (kanan 9/12) --}}
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Sidebar Menu Akun --}}
            <aside
                class="lg:col-span-3 lg:sticky lg:top-20 bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                <div class="hidden lg:block px-4 py-3 border-b border-slate-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Akun</p>
                </div>

                <div role="tablist" aria-label="Menu Pengaturan Akun"
                    class="flex lg:flex-col overflow-x-auto no-scrollbar p-2 lg:p-2.5 gap-1">
                    <button type="button" role="tab" aria-selected="{{ $activeStatus ? 'false' : 'true' }}"
                        data-tab="profil"
                        class="akun-tab shrink-0 flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-xs sm:text-sm transition text-left whitespace-nowrap {{ $activeStatus ? 'font-medium text-slate-600 hover:bg-slate-50 hover:text-shopee' : 'font-semibold bg-shopee-soft text-shopee' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Profil Saya
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-tab="pengaturan"
                        class="akun-tab shrink-0 flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-xs sm:text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-shopee transition text-left whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Pengaturan & Lainnya
                    </button>

                    <div class="hidden lg:block my-1.5 border-t border-slate-100"></div>
                </div>
            </aside>

            {{-- Area Panel Konten --}}
            <div class="lg:col-span-9 space-y-4">

                {{-- PANEL 1: PROFIL SAYA --}}
                <section id="panel-profil" role="tabpanel"
                    class="akun-panel {{ $activeStatus ? 'hidden' : '' }} bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-7">
                    <div class="pb-4 mb-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">Profil Saya</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kelola informasi profil kamu untuk
                            mengontrol,
                            melindungi, dan mengamankan akun.</p>
                    </div>

                    <form id="profileForm" action="{{ route('akun.update') }}" method="POST"
                        enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                        @csrf
                        @method('PUT')

                        <div class="md:col-span-8 space-y-4">
                            <div>
                                <label for="inputUsername"
                                    class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                                <input id="inputUsername" type="text" name="username" maxlength="40" required
                                    value="{{ $items['username'] ?? '' }}" placeholder="Masukkan username"
                                    class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                <p class="text-[11px] text-slate-400 mt-1">Maksimal 40 karakter.</p>
                                @error('username')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="inputEmail" class="text-xs font-semibold text-slate-700">Email</label>
                                    <span
                                        class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        Terverifikasi
                                    </span>
                                </div>
                                <input id="inputEmail" type="email" name="email" maxlength="80" required
                                    value="{{ $items['email'] ?? '' }}" placeholder="nama@email.com"
                                    class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inputPhone"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">No.
                                        HP</label>
                                    <input id="inputPhone" type="tel" name="no_hp" maxlength="15" required
                                        value="{{ $items['no_hp'] ?? '' }}" placeholder="081234567890"
                                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 tabular-nums focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                </div>

                                <div>
                                    <label for="inputGender"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis
                                        Kelamin</label>
                                    <select id="inputGender" name="jenis_kelamin" required
                                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                        <option value="Laki-laki" @selected(
                                            old('jenis_kelamin', $items['jenis_kelamin']
                                                ?? '') === 'Laki-laki'
                                        )>
                                            Laki-laki
                                        </option>
                                        <option value="Perempuan" @selected(
                                            old('jenis_kelamin', $items['jenis_kelamin']
                                                ?? '') === 'Perempuan'
                                        )>
                                            Perempuan
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <button type="button" data-tab-jump="alamat"
                                    class="p-3 rounded-lg bg-slate-50 border border-slate-200/80 hover:border-shopee hover:bg-shopee-soft/40 transition flex items-center justify-between text-left">
                                    <span>
                                        <span class="block font-semibold text-slate-800">Alamat Utama</span>
                                        <span class="block text-slate-500 mt-0.5 truncate max-w-[180px]">{{
                                            $items['alamat'] ?? '-' }}</span>
                                    </span>
                                    <span class="text-shopee font-semibold shrink-0">Ubah</span>
                                </button>

                                <button type="button" data-tab-jump="password"
                                    class="p-3 rounded-lg bg-slate-50 border border-slate-200/80 hover:border-shopee hover:bg-shopee-soft/40 transition flex items-center justify-between text-left">
                                    <span>
                                        <span class="block font-semibold text-slate-800">Password</span>
                                        <span class="block text-slate-500 mt-0.5">••••••••••</span>
                                    </span>
                                    <span class="text-shopee font-semibold shrink-0">Ganti</span>
                                </button>
                            </div>

                            <div class="pt-3">
                                <button type="submit"
                                    class="h-11 px-7 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>

                        <div
                            class="md:col-span-4 md:border-l md:border-slate-100 md:pl-7 flex flex-col items-center text-center pt-2">
                            <div
                                class="w-28 h-28 rounded-full bg-shopee-soft text-shopee font-extrabold text-3xl flex items-center justify-center border-2 border-shopee-border overflow-hidden shadow-xs">
                                <span id="sideAvatarText">{{ strtoupper(substr($items['username'] ?? 'US', 0, 2))
                                    }}</span>
                                <img id="sideAvatarImg" src="" alt="Preview Foto Profil"
                                    class="hidden w-full h-full object-cover">
                            </div>
                            <label for="avatarInput"
                                class="mt-4 cursor-pointer px-4 py-2 rounded-lg border border-slate-300 bg-white hover:border-shopee hover:text-shopee text-xs font-semibold text-slate-700 transition">
                                Pilih Gambar
                            </label>
                            <input id="avatarInput" type="file" name="avatar" accept="image/png, image/jpeg, image/webp"
                                class="hidden">
                            <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">
                                Ukuran gambar maks. 1 MB<br>Format: JPG, PNG, atau WEBP
                            </p>
                        </div>
                    </form>
                </section>

                {{-- PANEL 2: PESANAN SAYA (Hanya untuk customer) --}}
                @if (!$isAdmin)
                    <section id="panel-pesanan" role="tabpanel"
                        class="akun-panel {{ $activeStatus ? '' : 'hidden' }} bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                        <div
                            class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">
                                    Pesanan Saya
                                    @if ($activeStatus && $activeStatus !== 'semua')
                                        <span class="text-sm font-semibold text-shopee ml-1">•
                                            {{ ucfirst($activeStatus) }}</span>
                                    @endif
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pantau status paket dan riwayat
                                    transaksimu
                                    di PasarKita.</p>
                            </div>
                            <a href="{{ route('akun.index', ['status' => 'semua']) }}"
                                class="text-xs font-semibold text-shopee hover:underline inline-flex items-center gap-1">
                                Lihat Semua
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        </div>

                        <div id="miniOrderList" class="divide-y divide-slate-100">
                            @forelse ($pesanans ?? [] as $pesanan)
                                                    @php
                                                                                    $paymentStatus = strtolower(trim($pesanan['payment_status'] ?? ''));
                                                        $statusPengiriman = strtolower(trim($pesanan['status'] ?? ''));

                                                        $isPending = $pesanan['_is_pending'] ?? false;
                                                        $isAutoCanceled = $pesanan['_is_auto_canceled'] ?? false;
                                                        $batasBayar = $pesanan['_batas_bayar'] ?? null;

                                                        if (
                                                            $paymentStatus === 'failed' ||
                                                            $paymentStatus === 'expired' ||
                                                            $statusPengiriman === 'dibatalkan' ||
                                                            $isAutoCanceled
                                                        ) {
                                                            $labelStatus = $isAutoCanceled
                                                                ? 'Dibatalkan Otomatis'
                                                                : ($statusPengiriman === 'dibatalkan' ? 'Dibatalkan' : ucfirst($paymentStatus));
                                                            $badgeClass = 'bg-red-50 text-red-700 border-red-200/80';
                                                        } elseif ($isPending) {
                                                            $labelStatus = 'Belum Dibayar';
                                                            $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200/80';
                                                        } else {
                                                            $labelStatus = ucfirst($statusPengiriman ?: 'Sedang Dikemas');
                                                            $badgeClass = match ($statusPengiriman) {
                                                                'sedang dikemas', 'dikemas' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                                                'dikirim', 'di gudang', 'sedang diantar' => 'bg-indigo-50 text-indigo-700
                                                                                    border-indigo-200/80',
                                                                'pesanan sampai' => 'bg-teal-50 text-teal-700 border-teal-200/80',
                                                                'pesanan selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                                                'pesanan direturn' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                                                default => 'bg-slate-100 text-slate-700 border-slate-200/80',
                                                            };
                                                        }

                                                        $produk = $pesanan['produk'] ?? [];
                                                        $gambarProduk = $produk['gambar'] ?? ($produk['image'] ?? null);
                                                        $encryptedOrderId =
                                                            \Illuminate\Support\Facades\Crypt::encryptString($pesanan['order_id']);
                                                    @endphp
                                                    <article
                                                        data-order-status="{{ $isPending ? 'belum dibayar' : ($isAutoCanceled ? 'dibatalkan' : $statusPengiriman) }}"
                                                        class="mini-order-card p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition">
                                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                                            <div class="flex items-center gap-2">
                                                                <span
                                                                    class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                                                                <span class="font-bold text-slate-900">PasarKita Official Store</span>
                                                                <span class="text-slate-300">|</span>
                                                                <span class="text-slate-500 tabular-nums">#{{ $pesanan['order_id'] ?? '-'
                                                                    }}</span>
                                                            </div>
                                                            <span
                                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                                                {{ $labelStatus }}
                                                            </span>
                                                        </div>

                                                        <a href="{{ route('pesanan.index', $encryptedOrderId) }}"
                                                            class="group flex items-center gap-3.5 rounded-lg p-1 -m-1 hover:bg-slate-100/70 transition">
                                                            <div
                                                                class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg bg-slate-100 border border-slate-200/70 overflow-hidden shrink-0 flex items-center justify-center">
                                                                @if ($gambarProduk)
                                                                    <img
                                                                        src="{{ str_starts_with($gambarProduk, 'http') ? $gambarProduk : 'http://127.0.0.1:8080/' . ltrim($gambarProduk, '/') }}"
                                                                        alt="{{ $produk['nama_produk'] ?? 'Produk' }}"
                                                                        class="w-full h-full object-cover group-hover:scale-105 transition">
                                                                @else
                                                                    <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor"
                                                                        stroke-width="1.5" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                                                    </svg>
                                                                @endif
                                                            </div>

                                                            <div class="flex-1 min-w-0">
                                                                <h3
                                                                    class="text-xs sm:text-sm font-semibold text-slate-900 group-hover:text-shopee transition truncate">
                                                                    {{ $produk['nama_produk'] ?? 'Produk Pesanan' }}
                                                                </h3>
                                                                <p class="text-[11px] text-slate-500 mt-1">
                                                                    Qty: {{ $pesanan['qty'] ?? 1 }}
                                                                </p>
                                                                <p
                                                                    class="text-[11px] font-medium text-shopee mt-1.5 inline-flex items-center gap-0.5">
                                                                    Lihat Detail Pesanan
                                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                                        stroke-width="2.2" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                                                    </svg>
                                                                </p>
                                                            </div>

                                                            <div class="text-right shrink-0">
                                                                <p class="text-[11px] text-slate-400">Total</p>
                                                                <p class="text-sm font-extrabold text-shopee tabular-nums">
                                                                    Rp
                                                                    {{ number_format((int) ($pesanan['total'] ?? ($pesanan['total_harga'] ??
                                0)), 0, ',', '.') }}
                                                                </p>
                                                            </div>
                                                        </a>

                                                        @if ($isPending)
                                                            <div
                                                                class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                                                <p class="text-[11px] text-amber-700">
                                                                    @if ($batasBayar)
                                                                        Bayar sebelum <strong class="tabular-nums">{{
                                                                            $batasBayar->locale('id')->translatedFormat('d M Y, H:i')
                                                                            }}</strong>
                                                                    @else
                                                                        Selesaikan pembayaran dalam 24 jam
                                                                    @endif
                                                                </p>

                                                                <div class="flex items-center gap-2 ml-auto">
                                                                    <form action="{{ route('pesanans.status', $pesanan['order_id']) }}"
                                                                        method="POST"
                                                                        onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="status" value="dibatalkan">
                                                                        <button type="submit"
                                                                            class="px-4 py-2 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-red-600 text-xs font-bold transition active:scale-95">
                                                                            Batalkan
                                                                        </button>
                                                                    </form>

                                                                    @if (!empty($pesanan['redirect_url']))
                                                                        <a href="{{ $pesanan['redirect_url'] }}" target="_blank"
                                                                            rel="noopener noreferrer"
                                                                            class="px-4 py-2 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-xs font-bold transition active:scale-95">
                                                                            Bayar Sekarang
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if (!$isPending && !$isAutoCanceled && $statusPengiriman === 'pesanan sampai')
                                                            <div
                                                                class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-slate-100">
                                                                <form action="{{ route('pesanans.status', $pesanan['order_id']) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <input type="hidden" name="status" value="pesanan selesai">
                                                                    <button type="submit"
                                                                        class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition active:scale-95">
                                                                        Pesanan Selesai
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    </article>
                            @empty
                                <div id="miniOrderEmpty" class="p-10 text-center">
                                    <p class="text-sm font-semibold text-slate-800">Tidak ada pesanan pada status
                                        ini</p>
                                    <p class="text-xs text-slate-500 mt-1">Pesananmu akan tampil di sini sesuai status
                                        pengiriman.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                @endif

                {{-- PANEL 3: ALAMAT PENGIRIMAN --}}
                <section id="panel-alamat" role="tabpanel"
                    class="akun-panel hidden bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                    <div class="shopee-envelope-line"></div>
                    <div class="p-5 sm:p-7 space-y-6">
                        <div class="pb-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Alamat Pengiriman</h2>
                                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Digunakan otomatis sebagai alamat
                                    tujuan saat kamu melakukan checkout.</p>
                            </div>
                            <span
                                class="text-[10px] font-bold uppercase tracking-wide text-shopee bg-shopee-soft border border-shopee-border px-2.5 py-1 rounded-full">Alamat
                                Utama</span>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                            <p class="text-sm font-bold text-slate-900">
                                <span id="addrNamePreview">{{ $items['username'] ?? 'User' }}</span>
                                <span class="font-normal text-slate-500 ml-1 tabular-nums" id="addrPhonePreview">{{
                                    $items['no_hp'] ?? '-' }}</span>
                            </p>
                            <p id="addrTextPreview" class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $items['alamat'] ?? '-' }}
                            </p>
                        </div>

                        <form id="addressForm" action="#" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label for="inputAlamat"
                                    class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat
                                    Lengkap</label>
                                <textarea id="inputAlamat" name="alamat" rows="3" required
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, provinsi, kode pos"
                                    class="w-full p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition resize-none">{{ $items['alamat'] ?? '' }}</textarea>
                            </div>
                            <button type="submit"
                                class="h-11 px-7 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                                Simpan Alamat
                            </button>
                        </form>
                    </div>
                </section>

                {{-- PANEL 4: UBAH PASSWORD --}}
                <section id="panel-password" role="tabpanel"
                    class="akun-panel hidden bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-7">
                    <div class="pb-4 mb-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">Ubah Password</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Untuk keamanan akun, mohon gunakan password
                            yang kuat dan jangan bagikan kepada siapa pun.</p>
                    </div>

                    <div
                        class="mb-6 rounded-xl bg-amber-50/80 border border-amber-200/80 px-4 py-3 flex items-start gap-2.5 text-xs text-amber-800">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span>Gunakan minimal <strong>8 karakter</strong> dengan kombinasi huruf besar, huruf kecil, dan
                            angka.</span>
                    </div>

                    @if (session('success'))
                        <div
                            class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200/80 px-4 py-3 text-xs font-medium text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="mb-4 rounded-xl bg-red-50 border border-red-200/80 px-4 py-3 text-xs font-medium text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="passwordForm" action="{{ route('akun.password') }}" method="POST" novalidate
                        class="max-w-lg space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="currentPassword"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">Password
                                Saat Ini</label>
                            <div class="relative">
                                <input id="currentPassword" type="password" name="current_password"
                                    placeholder="Masukkan password lama"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-slate-50 border {{ $errors->has('current_password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm focus:bg-white focus:outline-none focus:ring-2 transition">
                                <button type="button" data-toggle-pass="currentPassword"
                                    aria-label="Tampilkan password saat ini"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="newPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Password
                                Baru</label>
                            <div class="relative">
                                <input id="newPassword" type="password" name="password" placeholder="Minimal 8 karakter"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-slate-50 border {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm focus:bg-white focus:outline-none focus:ring-2 transition">
                                <button type="button" data-toggle-pass="newPassword"
                                    aria-label="Tampilkan password baru"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                            <div class="mt-2 space-y-1">
                                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div id="strengthBar"
                                        class="h-full w-0 rounded-full transition-all duration-300 bg-slate-300">
                                    </div>
                                </div>
                                <p id="strengthText" class="text-[11px] text-slate-400">Kekuatan password: —</p>
                            </div>
                        </div>

                        <div>
                            <label for="confirmPassword"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password
                                Baru</label>
                            <div class="relative">
                                <input id="confirmPassword" type="password" name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                <button type="button" data-toggle-pass="confirmPassword"
                                    aria-label="Tampilkan konfirmasi password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </button>
                            </div>
                            <p id="matchText" class="text-[11px] mt-1 min-h-[16px]"></p>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="h-11 px-7 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                                Perbarui Password
                            </button>
                        </div>
                    </form>
                </section>

                {{-- PANEL 5: PENGATURAN & LAINNYA --}}
                <section id="panel-pengaturan" role="tabpanel" class="akun-panel hidden space-y-4">
                    <div class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Preferensi Notifikasi</h2>
                        <p class="text-xs text-slate-500 mt-0.5 mb-4">Atur informasi yang ingin kamu terima dari
                            PasarKita.
                        </p>

                        <div class="divide-y divide-slate-100">
                            <label class="py-3.5 flex items-center justify-between gap-4 cursor-pointer">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800">Status Pesanan</span>
                                    <span class="block text-xs text-slate-500">Pembaruan pembayaran, pengiriman, dan
                                        pesanan selesai.</span>
                                </span>
                                <input type="checkbox" checked class="sr-only peer">
                                <span
                                    class="relative w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-shopee transition shrink-0 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                            </label>

                            <label class="py-3.5 flex items-center justify-between gap-4 cursor-pointer">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800">Promo & Flash Sale</span>
                                    <span class="block text-xs text-slate-500">Info voucher gratis ongkir dan diskon
                                        harian
                                        pilihan.</span>
                                </span>
                                <input type="checkbox" checked class="sr-only peer">
                                <span
                                    class="relative w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-shopee transition shrink-0 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                            </label>

                            <label class="py-3.5 flex items-center justify-between gap-4 cursor-pointer">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800">Peringatan Keamanan</span>
                                    <span class="block text-xs text-slate-500">Notifikasi saat ada perubahan password
                                        atau
                                        login perangkat baru.</span>
                                </span>
                                <input type="checkbox" checked class="sr-only peer">
                                <span
                                    class="relative w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-shopee transition shrink-0 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                            </label>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden divide-y divide-slate-100">
                        @if (!$isAdmin)
                            <a href="{{ route('keranjang.index') }}"
                                class="px-5 sm:px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition">
                                <span class="flex items-center gap-3 text-sm font-medium text-slate-800">
                                    <span
                                        class="w-9 h-9 rounded-lg bg-orange-50 text-shopee flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                                        </svg>
                                    </span>
                                    Keranjang Belanja
                                </span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>

                            <a href="{{ route('akun.index', ['status' => 'semua']) }}"
                                class="px-5 sm:px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition">
                                <span class="flex items-center gap-3 text-sm font-medium text-slate-800">
                                    <span
                                        class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                                        </svg>
                                    </span>
                                    Riwayat Semua Pesanan
                                </span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        @endif

                        <div class="px-5 sm:px-6 py-4 flex items-center justify-between text-sm">
                            <span class="flex items-center gap-3 font-medium text-slate-800">
                                <span
                                    class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                    </svg>
                                </span>
                                Status Keamanan Akun
                            </span>
                            <span
                                class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Aman
                                & Aktif</span>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl border border-red-200/70 shadow-xs p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Keluar dari Akun</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Kamu dapat masuk kembali kapan saja menggunakan
                                email
                                dan password kamu.</p>
                        </div>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" data-open-logout
                                class="shrink-0 h-10 px-5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition active:scale-95">
                                Keluar (Logout)
                            </button>
                        </form>
                    </div>
                </section>

            </div>
        </div>
    </main>

    {{-- Script interaktif --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('.akun-tab');
            const panels = document.querySelectorAll('.akun-panel');

            function showTab(tabName) {
                panels.forEach(panel => panel.classList.add('hidden'));

                const activePanel = document.getElementById('panel-' + tabName);
                if (activePanel) activePanel.classList.remove('hidden');

                tabButtons.forEach(btn => {
                    const isActive = btn.dataset.tab === tabName;
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    btn.classList.toggle('bg-shopee-soft', isActive);
                    btn.classList.toggle('text-shopee', isActive);
                    btn.classList.toggle('font-semibold', isActive);
                    btn.classList.toggle('text-slate-600', !isActive);
                    btn.classList.toggle('font-medium', !isActive);
                });
            }

            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => showTab(btn.dataset.tab));
            });

            document.querySelectorAll('[data-tab-jump]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetTab = btn.dataset.tabJump;
                    showTab(targetTab);
                    document.getElementById('panel-' + targetTab)?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });

            @if ($errors->has('current_password') || $errors->has('password'))
                showTab('password');
            @endif

            document.querySelectorAll('[data-toggle-pass]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.togglePass);
                    if (!input) return;
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            });

            const newPass = document.getElementById('newPassword');
            const confirmPass = document.getElementById('confirmPassword');
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            const matchText = document.getElementById('matchText');

            function checkStrength() {
                if (!newPass || !strengthBar || !strengthText) return;
                const val = newPass.value;
                let score = 0;
                if (val.length >= 8) score++;
                if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
                if (/\d/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;

                const levels = [
                    { width: '0%', color: 'bg-slate-300', label: 'Kekuatan password: —' },
                    { width: '25%', color: 'bg-red-500', label: 'Kekuatan password: Lemah (minimal 8 karakter)' },
                    { width: '50%', color: 'bg-amber-500', label: 'Kekuatan password: Cukup' },
                    { width: '75%', color: 'bg-sky-500', label: 'Kekuatan password: Kuat' },
                    { width: '100%', color: 'bg-emerald-500', label: 'Kekuatan password: Sangat Kuat' },
                ];

                const lvl = val.length === 0 ? levels[0] : (val.length < 8 ? levels[1] : levels[Math.max(2, score)]);
                strengthBar.style.width = lvl.width;
                strengthBar.className = `h-full rounded-full transition-all duration-300 ${lvl.color}`;
                strengthText.textContent = lvl.label;
            }

            function checkMatch() {
                if (!newPass || !confirmPass || !matchText) return;
                if (!confirmPass.value) {
                    matchText.textContent = '';
                    matchText.className = 'text-[11px] mt-1 min-h-[16px]';
                    return;
                }
                if (newPass.value === confirmPass.value) {
                    matchText.textContent = 'Password cocok.';
                    matchText.className = 'text-[11px] font-medium text-emerald-600 mt-1 min-h-[16px]';
                } else {
                    matchText.textContent = 'Konfirmasi password tidak cocok.';
                    matchText.className = 'text-[11px] font-medium text-red-600 mt-1 min-h-[16px]';
                }
            }

            newPass?.addEventListener('input', () => {
                checkStrength();
                checkMatch();
            });
            confirmPass?.addEventListener('input', checkMatch);
        });
    </script>
@endsection