@extends('layouts.app')
@section('content')
    <main class="max-w-6xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-5 flex-1">

        <!-- KARTU RINGKASAN AKUN + STATUS PESANAN CEPAT -->
        <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
            <div class="bg-gradient-to-r from-[#EE4D2D] via-[#F65B33] to-[#FF7B47] px-5 sm:px-6 py-5 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <!-- Avatar -->
                        <div class="relative shrink-0">
                            <div id="heroAvatar"
                                class="w-16 h-16 sm:w-18 sm:h-18 rounded-full bg-white text-shopee font-extrabold text-xl flex items-center justify-center shadow-md ring-4 ring-white/25 overflow-hidden">
                                @if (!empty($items['avatar']))
                                    <img id="heroAvatarImg" src="{{ $items['avatar'] }}" alt="Foto Profil"
                                        class="w-full h-full object-cover">
                                @else
                                    <span
                                        id="heroAvatarText">{{ strtoupper(substr($items['username'] ?? 'US', 0, 2)) }}</span>
                                @endif
                            </div>
                            <span
                                class="absolute bottom-0.5 right-0.5 w-4 h-4 rounded-full bg-emerald-400 border-2 border-white"
                                title="Akun Aktif"></span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 id="displayUsername" class="text-lg sm:text-xl font-extrabold tracking-tight truncate">
                                    {{ $items['username'] ?? 'User' }}
                                </h1>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wide bg-white/20 backdrop-blur-xs px-2 py-0.5 rounded-full">
                                    Member PasarKita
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
    ? \Carbon\Carbon::parse($items['created_at'])->locale('id')->translatedFormat('d F Y')
    : '-' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Strip Ringkasan Pesanan 4 Status ala Shopee -->
            <div class="grid grid-cols-4 divide-x divide-slate-100 bg-white">
                <button type="button" data-tab-jump="pesanan" data-order-filter="dikemas"
                    class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 hover:bg-shopee-soft/50 transition">
                    <div class="relative text-slate-600 group-hover:text-shopee transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <span
                            class="absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">1</span>
                    </div>
                    <span class="text-[11px] font-medium text-slate-700 group-hover:text-shopee">Dikemas</span>
                </button>

                <button type="button" data-tab-jump="pesanan" data-order-filter="dikirim"
                    class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 hover:bg-shopee-soft/50 transition">
                    <div class="relative text-slate-600 group-hover:text-shopee transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                        <span
                            class="absolute -top-1.5 -right-2 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">1</span>
                    </div>
                    <span class="text-[11px] font-medium text-slate-700 group-hover:text-shopee">Dikirim</span>
                </button>

                <button type="button" data-tab-jump="pesanan" data-order-filter="selesai"
                    class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 hover:bg-shopee-soft/50 transition">
                    <div class="relative text-slate-600 group-hover:text-shopee transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-medium text-slate-700 group-hover:text-shopee">Selesai</span>
                </button>

                <button type="button" data-tab-jump="pesanan" data-order-filter="dibatalkan"
                    class="group py-3.5 px-2 flex flex-col items-center justify-center gap-1 hover:bg-shopee-soft/50 transition">
                    <div class="relative text-slate-600 group-hover:text-shopee transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-medium text-slate-700 group-hover:text-shopee">Dibatalkan</span>
                </button>
            </div>
        </section>

        <!-- LAYOUT UTAMA 2 KOLOM: SIDEBAR MENU + PANEL KONTEN -->
        <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- Sidebar Menu Akun (Horizontal scroll di mobile, vertikal di desktop) -->
            <aside
                class="lg:col-span-3 lg:sticky lg:top-20 bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                <div class="hidden lg:block px-4 py-3 border-b border-slate-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Akun</p>
                </div>

                <div role="tablist" aria-label="Menu Pengaturan Akun"
                    class="flex lg:flex-col overflow-x-auto no-scrollbar p-2 lg:p-2.5 gap-1">
                    <button type="button" role="tab" aria-selected="true" data-tab="profil"
                        class="akun-tab shrink-0 flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-shopee-soft text-shopee transition text-left whitespace-nowrap">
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

                    <button type="button" data-open-logout
                        class="hidden lg:flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition text-left whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        Keluar Akun
                    </button>
                </div>
            </aside>

            <!-- Area Panel Konten -->
            <div class="lg:col-span-9 space-y-4">

                <!-- ================================================================
                                                         PANEL 1: PROFIL SAYA (Username, Email, No. HP, Jenis Kelamin, Foto)
                                                         ================================================================ -->
                <section id="panel-profil" role="tabpanel"
                    class="akun-panel bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-7">
                    <div class="pb-4 mb-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">Profil Saya</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kelola informasi profil kamu untuk mengontrol,
                            melindungi, dan mengamankan akun.</p>
                    </div>

                    <!-- Laravel: <form action="{{-- route('akun.update') --}}" method="POST" enctype="multipart/form-data"> -->
                    <form id="profileForm" action="#" method="POST" enctype="multipart/form-data"
                        class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                        <!-- @csrf -->
                        <!-- @method('PUT') -->

                        <!-- Kolom Form (Sesuai ERD tabel users) -->
                        <div class="md:col-span-8 space-y-4">
                            <div>
                                <label for="inputUsername"
                                    class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                                <input id="inputUsername" type="text" name="username" maxlength="40" required
                                    value="{{ $items['username'] }}" placeholder="Masukkan username"
                                    class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                <p class="text-[11px] text-slate-400 mt-1">Maksimal 40 karakter. Ditampilkan pada pesanan
                                    dan ulasan.</p>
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
                                    value="{{ $items['email'] }}" placeholder="nama@email.com"
                                    class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inputPhone" class="block text-xs font-semibold text-slate-700 mb-1.5">No.
                                        HP</label>
                                    <input id="inputPhone" type="tel" name="no_hp" maxlength="15" required
                                        value="{{ $items['no_hp'] }}" placeholder="081234567890"
                                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 tabular-nums focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                </div>

                                <div>
                                    <label for="inputGender"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
                                    <select id="inputGender" name="jenis_kelamin" required
                                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                        <option value="Laki-laki" @selected(old('jenis_kelamin', $items['jenis_kelamin'] ?? '') === 'Laki-laki')>
                                            Laki-laki
                                        </option>
                                        <option value="Perempuan" @selected(old('jenis_kelamin', $items['jenis_kelamin'] ?? '') === 'Perempuan')>
                                            Perempuan
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Shortcut Info Keamanan & Alamat -->
                            <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <button type="button" data-tab-jump="alamat"
                                    class="p-3 rounded-lg bg-slate-50 border border-slate-200/80 hover:border-shopee hover:bg-shopee-soft/40 transition flex items-center justify-between text-left">
                                    <span>
                                        <span class="block font-semibold text-slate-800">Alamat Utama</span>
                                        <span
                                            class="block text-slate-500 mt-0.5 truncate max-w-[180px]">{{ $items['alamat'] }}</span>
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

                        <!-- Kolom Upload Avatar ala Shopee -->
                        <div
                            class="md:col-span-4 md:border-l md:border-slate-100 md:pl-7 flex flex-col items-center text-center pt-2">
                            <div
                                class="w-28 h-28 rounded-full bg-shopee-soft text-shopee font-extrabold text-3xl flex items-center justify-center border-2 border-shopee-border overflow-hidden shadow-xs">
                                <span id="sideAvatarText">BS</span>
                                <img id="sideAvatarImg" src="" alt="Preview Foto Profil"
                                    class="hidden w-full h-full object-cover">
                            </div>
                            <label for="avatarInput"
                                class="mt-4 cursor-pointer px-4 py-2 rounded-lg border border-slate-300 bg-white hover:border-shopee hover:text-shopee text-xs font-semibold text-slate-700 transition">
                                Pilih Gambar
                            </label>
                            <input id="avatarInput" type="file" name="avatar"
                                accept="image/png, image/jpeg, image/webp" class="hidden">
                            <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">
                                Ukuran gambar maks. 1 MB<br>Format: JPG, PNG, atau WEBP
                            </p>
                        </div>
                    </form>
                </section>

                <!-- ================================================================
                                                         PANEL 2: PESANAN SAYA (Ringkasan + Filter Status + Link Lengkap)
                                                         ================================================================ -->
                <section id="panel-pesanan" role="tabpanel"
                    class="akun-panel hidden bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                    <div
                        class="px-5 sm:px-6 pt-5 pb-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Pesanan Saya</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pantau status paket dan riwayat transaksimu
                                di PasarKita.</p>
                        </div>
                        <!-- Laravel: href="{{-- route('pesanan.index') --}}}}" -->
                        <a href="../pesanan/index.blade.php"
                            class="text-xs font-semibold text-shopee hover:underline inline-flex items-center gap-1">
                            Lihat Semua
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>

                    <!-- Filter Status Mini -->
                    <div
                        class="flex overflow-x-auto no-scrollbar border-b border-slate-100 px-3 sm:px-5 text-xs sm:text-sm">
                        <button type="button" data-filter-order="semua"
                            class="mini-order-tab px-4 py-3 border-b-2 border-shopee text-shopee font-bold whitespace-nowrap transition">Semua</button>
                        <button type="button" data-filter-order="dikemas"
                            class="mini-order-tab px-4 py-3 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium whitespace-nowrap transition">Dikemas</button>
                        <button type="button" data-filter-order="dikirim"
                            class="mini-order-tab px-4 py-3 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium whitespace-nowrap transition">Dikirim</button>
                        <button type="button" data-filter-order="selesai"
                            class="mini-order-tab px-4 py-3 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium whitespace-nowrap transition">Selesai</button>
                        <button type="button" data-filter-order="dibatalkan"
                            class="mini-order-tab px-4 py-3 border-b-2 border-transparent text-slate-600 hover:text-shopee font-medium whitespace-nowrap transition">Dibatalkan</button>
                    </div>

                    <!-- Daftar Pesanan Terbaru -->
                    <!-- Laravel: foreach ($pesanans as $pesanan)
                        ...
                        endforeach -->
                    <div id="miniOrderList" class="divide-y divide-slate-100">
                        <!-- Order 1 -->
                        <article data-order-status="dikemas"
                            class="mini-order-card p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                                    <span class="font-bold text-slate-900">PasarKita Official Store</span>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-slate-500 tabular-nums">#PK-1024</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">Sedang
                                    Dikemas</span>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#ECEFF4" />
                                        <path d="M34 64C34 44 45 31 60 31C75 31 86 44 86 64" stroke="#1E293B"
                                            stroke-width="7" fill="none" />
                                        <rect x="26" y="58" width="14" height="29" rx="7"
                                            fill="#0F172A" />
                                        <rect x="80" y="58" width="14" height="29" rx="7"
                                            fill="#0F172A" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs sm:text-sm font-medium text-slate-900 truncate">Headphone Wireless
                                        Studio ANC Minimalist Matte Black</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Qty: 1 • 17 Des 2026</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[11px] text-slate-400">Total</p>
                                    <p class="text-sm font-extrabold text-shopee tabular-nums">Rp 489.000</p>
                                </div>
                            </div>
                        </article>

                        <!-- Order 2 -->
                        <article data-order-status="dikirim"
                            class="mini-order-card p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-[10px] font-bold bg-shopee text-white px-1.5 py-0.5 rounded">Star+</span>
                                    <span class="font-bold text-slate-900">PasarKita Gear</span>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-slate-500 tabular-nums">#PK-1021</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/70">Dalam
                                    Pengiriman</span>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#EDF1F5] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#EDF1F5" />
                                        <rect x="34" y="32" width="52" height="63" rx="11"
                                            fill="#334155" />
                                        <rect x="41" y="61" width="38" height="25" rx="5"
                                            fill="#475569" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs sm:text-sm font-medium text-slate-900 truncate">Tas Ransel Kanvas
                                        Anti Air 15.6 Inch Harian Kerja</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Qty: 1 • 15 Des 2026</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[11px] text-slate-400">Total</p>
                                    <p class="text-sm font-extrabold text-shopee tabular-nums">Rp 275.000</p>
                                </div>
                            </div>
                        </article>

                        <!-- Order 3 -->
                        <article data-order-status="selesai"
                            class="mini-order-card p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                                    <span class="font-bold text-slate-900">PasarKita Official Store</span>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-slate-500 tabular-nums">#PK-1019</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Selesai</span>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#F2EFEA] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#F2EFEA" />
                                        <rect x="49" y="17" width="22" height="86" rx="4"
                                            fill="#78350F" />
                                        <circle cx="60" cy="60" r="24" fill="#FFFFFF" stroke="#94A3B8"
                                            stroke-width="3" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs sm:text-sm font-medium text-slate-900 truncate">Jam Tangan Analog
                                        Kulit Asli Chronograph Silver</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Qty: 2 • 10 Des 2026</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[11px] text-slate-400">Total</p>
                                    <p class="text-sm font-extrabold text-shopee tabular-nums">Rp 698.000</p>
                                </div>
                            </div>
                        </article>

                        <!-- Order 4 -->
                        <article data-order-status="dibatalkan"
                            class="mini-order-card p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition opacity-85">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">PasarKita Home</span>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-slate-500 tabular-nums">#PK-1008</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/70">Dibatalkan</span>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#ECFDF5] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#ECFDF5" />
                                        <rect x="46" y="32" width="28" height="64" rx="7"
                                            fill="#0F766E" />
                                        <rect x="48" y="24" width="24" height="11" rx="3"
                                            fill="#1E293B" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs sm:text-sm font-medium text-slate-900 truncate">Tumbler Stainless
                                        Vacuum 500ml Insulated Tahan Panas</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Qty: 1 • 04 Des 2026</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[11px] text-slate-400">Total</p>
                                    <p class="text-sm font-extrabold text-slate-700 tabular-nums">Rp 129.000</p>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div id="miniOrderEmpty" class="hidden p-10 text-center">
                        <p class="text-sm font-semibold text-slate-800">Tidak ada pesanan pada status ini</p>
                        <p class="text-xs text-slate-500 mt-1">Pesananmu akan tampil di sini sesuai status pengiriman.</p>
                    </div>

                    <div
                        class="px-5 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">Menampilkan riwayat pesanan terbaru</span>
                        <a href="../pesanan/index.blade.php"
                            class="px-4 py-2 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-xs font-bold transition active:scale-95">
                            Buka Halaman Pesanan
                        </a>
                    </div>
                </section>

                <!-- ================================================================
                                                         PANEL 3: ALAMAT PENGIRIMAN (Garis Amplop Shopee + Form Edit)
                                                         ================================================================ -->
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

                        <!-- Preview Kartu Alamat -->
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                            <p class="text-sm font-bold text-slate-900">
                                <span id="addrNamePreview">Budi Santoso</span>
                                <span class="font-normal text-slate-500 ml-1 tabular-nums" id="addrPhonePreview">(+62)
                                    812-3456-7890</span>
                            </p>
                            <p id="addrTextPreview" class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Jl. Asia Afrika No. 12, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111
                            </p>
                        </div>

                        <!-- Form Edit Alamat (Sesuai kolom alamat di tabel users) -->
                        <!-- Laravel: <form action="{{-- route('akun.alamat.update') --}}}}" method="POST"> -->
                        <form id="addressForm" action="#" method="POST" class="space-y-4">
                            <!-- @csrf -->
                            <!-- @method('PUT') -->
                            <div>
                                <label for="inputAlamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat
                                    Lengkap</label>
                                <textarea id="inputAlamat" name="alamat" rows="3" required
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, provinsi, kode pos"
                                    class="w-full p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition resize-none">Jl. Asia Afrika No. 12, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111</textarea>
                            </div>
                            <button type="submit"
                                class="h-11 px-7 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                                Simpan Alamat
                            </button>
                        </form>
                    </div>
                </section>

                <!-- ================================================================
                                                         PANEL 4: UBAH PASSWORD (Show/Hide + Strength + Match Check)
                                                         ================================================================ -->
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

                    <!-- Laravel: <form action="{{-- route('akun.password.update') --}}}}" method="POST"> -->
                    <form id="passwordForm" action="#" method="POST" class="max-w-lg space-y-4">
                        <!-- @csrf -->
                        <!-- @method('PUT') -->

                        <div>
                            <label for="currentPassword"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">Password Saat Ini</label>
                            <div class="relative">
                                <input id="currentPassword" type="password" name="current_password" required
                                    placeholder="Masukkan password lama"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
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
                        </div>

                        <div>
                            <label for="newPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Password
                                Baru</label>
                            <div class="relative">
                                <input id="newPassword" type="password" name="password" required minlength="8"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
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
                            <!-- Indikator Kekuatan Password -->
                            <div class="mt-2 space-y-1">
                                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div id="strengthBar"
                                        class="h-full w-0 rounded-full transition-all duration-300 bg-slate-300"></div>
                                </div>
                                <p id="strengthText" class="text-[11px] text-slate-400">Kekuatan password: —</p>
                            </div>
                        </div>

                        <div>
                            <label for="confirmPassword"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                            <div class="relative">
                                <input id="confirmPassword" type="password" name="password_confirmation" required
                                    minlength="8" placeholder="Ulangi password baru"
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

                <!-- ================================================================
                                                         PANEL 5: PENGATURAN & LAINNYA (Notifikasi, Keamanan, Bantuan, Logout)
                                                         ================================================================ -->
                <section id="panel-pengaturan" role="tabpanel" class="akun-panel hidden space-y-4">
                    <!-- Notifikasi -->
                    <div class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Preferensi Notifikasi</h2>
                        <p class="text-xs text-slate-500 mt-0.5 mb-4">Atur informasi yang ingin kamu terima dari PasarKita.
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
                                    <span class="block text-xs text-slate-500">Info voucher gratis ongkir dan diskon harian
                                        pilihan.</span>
                                </span>
                                <input type="checkbox" checked class="sr-only peer">
                                <span
                                    class="relative w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-shopee transition shrink-0 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                            </label>

                            <label class="py-3.5 flex items-center justify-between gap-4 cursor-pointer">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800">Peringatan Keamanan</span>
                                    <span class="block text-xs text-slate-500">Notifikasi saat ada perubahan password atau
                                        login perangkat baru.</span>
                                </span>
                                <input type="checkbox" checked class="sr-only peer">
                                <span
                                    class="relative w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-shopee transition shrink-0 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Akses Cepat & Info Lainnya -->
                    <div
                        class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden divide-y divide-slate-100">
                        <a href="../keranjang/index.blade.php"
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
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>

                        <a href="../pesanan/index.blade.php"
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
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>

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

                    <!-- Logout Card -->
                    <div
                        class="bg-white rounded-xl border border-red-200/70 shadow-xs p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Keluar dari Akun</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Kamu dapat masuk kembali kapan saja menggunakan email
                                dan password kamu.</p>
                        </div>
                        <button type="button" data-open-logout
                            class="shrink-0 h-10 px-5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition active:scale-95">
                            Keluar (Logout)
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('.akun-tab');
            const panels = document.querySelectorAll('.akun-panel');
            const orderTabs = document.querySelectorAll('.mini-order-tab');
            const orderCards = document.querySelectorAll('.mini-order-card');
            const orderEmpty = document.getElementById('miniOrderEmpty');

            // Fungsi pindah panel utama (profil, pesanan, alamat, password, pengaturan)
            function showTab(tabName) {
                // Sembunyikan semua panel
                panels.forEach(panel => {
                    panel.classList.add('hidden');
                });

                // Tampilkan panel yang dipilih
                const activePanel = document.getElementById('panel-' + tabName);
                if (activePanel) {
                    activePanel.classList.remove('hidden');
                }

                // Ubah gaya tombol sidebar yang aktif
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

            // Fungsi filter status pesanan (semua, dikemas, dikirim, selesai, dibatalkan)
            function filterOrders(status) {
                let visibleCount = 0;

                orderTabs.forEach(tab => {
                    const isActive = tab.dataset.filterOrder === status;
                    tab.classList.toggle('border-shopee', isActive);
                    tab.classList.toggle('text-shopee', isActive);
                    tab.classList.toggle('font-bold', isActive);
                    tab.classList.toggle('border-transparent', !isActive);
                    tab.classList.toggle('text-slate-600', !isActive);
                    tab.classList.toggle('font-medium', !isActive);
                });

                orderCards.forEach(card => {
                    const match = status === 'semua' || card.dataset.orderStatus === status;
                    card.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                if (orderEmpty) {
                    orderEmpty.classList.toggle('hidden', visibleCount > 0);
                }
            }

            // 1. Klik tombol tab di sidebar kiri
            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    showTab(btn.dataset.tab);
                });
            });

            // 2. Klik tombol shortcut (Dikemas, Dikirim, Selesai, Dibatalkan, Alamat Utama, Ganti Password)
            document.querySelectorAll('[data-tab-jump]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetTab = btn.dataset.tabJump;
                    const orderFilter = btn.dataset.orderFilter;

                    showTab(targetTab);

                    if (orderFilter) {
                        filterOrders(orderFilter);
                    }

                    // Scroll halus ke panel supaya langsung terlihat di layar HP
                    const targetPanel = document.getElementById('panel-' + targetTab);
                    targetPanel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            // 3. Klik tab filter status di dalam panel Pesanan Saya
            orderTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    filterOrders(tab.dataset.filterOrder);
                });
            });
        });
    </script>
@endsection
