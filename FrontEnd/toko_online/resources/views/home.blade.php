@extends('layouts.app')
@section('content')
    <main class="flex-1 space-y-5">

        <!-- ================================================================
             AREA PUTIH ATAS: BANNER CAROUSEL + 2 BANNER SAMPING + 10 IKON KATEGORI
             ================================================================ -->
        <div class="bg-white border-b border-slate-200/70">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-4 sm:pt-5 pb-5">

                {{-- Grid Banner Utama (8 Kolom) + 2 Banner Samping (4 Kolom) --}}
                <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-2.5 sm:gap-3">
                    {{-- Banner Carousel (dikontrol JS yang sudah ada di layouts/app.blade.php) --}}
                    <div
                        class="lg:col-span-8 relative rounded-lg overflow-hidden aspect-[16/8] sm:aspect-[16/6.4] bg-gradient-to-br from-[#EE4D2D] via-[#F75934] to-[#FF8A50] text-white select-none shadow-xs">
                        {{-- Slide 1 --}}
                        <div
                            class="banner-slide absolute inset-0 p-6 sm:p-10 flex items-center justify-between opacity-100"
                            data-slide="0">
                            <div class="max-w-md z-10">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-xs text-[11px] font-semibold tracking-wide uppercase">
                                    Promo Akhir Tahun
                                </span>
                                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-[1.1] mt-3">
                                    Belanja Hemat<br>Diskon s/d <span class="text-amber-200">50%</span>
                                </h1>
                                <p class="text-xs sm:text-sm text-white/90 mt-2.5 max-w-xs sm:max-w-sm">
                                    Produk kurasi original dari seller tepercaya, gratis ongkir ke seluruh Indonesia.
                                </p>
                                <a href="#flash-sale"
                                    class="inline-flex items-center gap-1.5 mt-4 px-4 sm:px-5 py-2 rounded-md bg-white text-shopee font-bold text-xs sm:text-sm shadow-sm hover:bg-amber-50 active:scale-95 transition">
                                    Serbu Sekarang
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </a>
                            </div>
                            <svg class="hidden sm:block w-48 h-48 md:w-56 md:h-56 shrink-0 opacity-95 drop-shadow-lg"
                                viewBox="0 0 200 200" fill="none">
                                <circle cx="105" cy="100" r="78" fill="white" fill-opacity="0.14" />
                                <circle cx="105" cy="100" r="56" fill="white" fill-opacity="0.18" />
                                <rect x="64" y="66" width="82" height="78" rx="12" fill="white" />
                                <path d="M84 66C84 52 93 42 105 42C117 42 126 52 126 66" stroke="#EE4D2D"
                                    stroke-width="8" stroke-linecap="round" />
                                <circle cx="105" cy="106" r="21" fill="#FFF4F0" />
                                <path d="M97 106.5L103 112.5L115 99.5" stroke="#EE4D2D" stroke-width="5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="148" cy="56" r="14" fill="#FDE047" />
                                <text x="148" y="61" text-anchor="middle" fill="#B45309" font-size="11"
                                    font-weight="800" font-family="Inter">%</text>
                            </svg>
                        </div>

                        {{-- Slide 2 --}}
                        <div
                            class="banner-slide absolute inset-0 p-6 sm:p-10 flex items-center justify-between opacity-0 pointer-events-none bg-gradient-to-br from-slate-900 via-slate-800 to-orange-900"
                            data-slide="1">
                            <div class="max-w-md z-10">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-500/30 text-orange-200 text-[11px] font-semibold tracking-wide uppercase">
                                    Elektronik & Audio
                                </span>
                                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-[1.1] mt-3">
                                    Upgrade Meja Kerja<br>Lebih <span class="text-orange-400">Minimalis</span>
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-300 mt-2.5 max-w-xs sm:max-w-sm">
                                    Headphone ANC, lampu meja warm LED, dan aksesoris harian bergaransi resmi.
                                </p>
                                <a href="#rekomendasi"
                                    class="inline-flex items-center gap-1.5 mt-4 px-4 sm:px-5 py-2 rounded-md bg-shopee text-white font-bold text-xs sm:text-sm shadow-sm hover:bg-shopee-dark active:scale-95 transition">
                                    Lihat Koleksi
                                </a>
                            </div>
                            <svg class="hidden sm:block w-48 h-48 md:w-52 md:h-52 shrink-0 opacity-90"
                                viewBox="0 0 200 200" fill="none">
                                <circle cx="100" cy="100" r="76" fill="#EE4D2D" fill-opacity="0.18" />
                                <path d="M55 110C55 78 75 56 100 56C125 56 145 78 145 110" stroke="#F8FAFC"
                                    stroke-width="12" stroke-linecap="round" />
                                <rect x="44" y="102" width="24" height="44" rx="10" fill="#EE4D2D" />
                                <rect x="132" y="102" width="24" height="44" rx="10" fill="#EE4D2D" />
                            </svg>
                        </div>

                        {{-- Navigasi Slide --}}
                        <button type="button" id="prevSlide" aria-label="Slide sebelumnya"
                            class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/25 hover:bg-black/45 text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <button type="button" id="nextSlide" aria-label="Slide berikutnya"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/25 hover:bg-black/45 text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        {{-- Indikator Dots --}}
                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-10">
                            <button type="button" class="banner-dot w-5 h-1.5 rounded-full bg-white transition-all"
                                data-dot="0"></button>
                            <button type="button" class="banner-dot w-1.5 h-1.5 rounded-full bg-white/50 transition-all"
                                data-dot="1"></button>
                        </div>
                    </div>

                    {{-- 2 Banner Samping --}}
                    <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-2.5 sm:gap-3">
                        <a href="#rekomendasi"
                            class="group rounded-lg bg-gradient-to-r from-amber-50 to-orange-100 border border-orange-200/70 p-4 sm:p-5 flex items-center justify-between overflow-hidden hover:border-orange-300 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-shopee">Gratis
                                    Ongkir</span>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug mt-0.5">Tanpa
                                    Min.<br>Belanja Rp 0</h3>
                                <span
                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-shopee mt-2 group-hover:translate-x-0.5 transition-transform">Klaim
                                    Voucher →</span>
                            </div>
                            <span
                                class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-white text-shopee flex items-center justify-center shadow-sm shrink-0">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="1.9"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                            </span>
                        </a>

                        <a href="#rekomendasi"
                            class="group rounded-lg bg-gradient-to-r from-sky-50 to-indigo-50 border border-sky-200/70 p-4 sm:p-5 flex items-center justify-between overflow-hidden hover:border-sky-300 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-sky-700">PasarKita
                                    Mall</span>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug mt-0.5">Garansi
                                    100%<br>Produk Original</h3>
                                <span
                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-sky-700 mt-2 group-hover:translate-x-0.5 transition-transform">Cek
                                    Produk →</span>
                            </div>
                            <span
                                class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-white text-sky-600 flex items-center justify-center shadow-sm shrink-0">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="1.9"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Grid 10 Menu Ikon Cepat --}}
                <div id="kategori" class="reveal grid grid-cols-5 lg:grid-cols-10 gap-y-4 gap-x-2 mt-6 pt-2">
                    <a href="#flash-sale" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-orange-50 border border-orange-100 text-shopee flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Flash Sale</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Gratis
                            Ongkir</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Elektronik</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-violet-50 border border-violet-100 text-violet-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Jam Tangan</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Tas & Kulit</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Audio</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-teal-50 border border-teal-100 text-teal-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Rumah</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">COD Cek</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-pink-50 border border-pink-100 text-pink-600 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Voucher</span>
                    </a>
                    <a href="#rekomendasi" class="group flex flex-col items-center text-center gap-1.5">
                        <span
                            class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center group-hover:-translate-y-0.5 group-hover:shadow-sm transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                        </span>
                        <span class="text-[11px] sm:text-xs font-medium text-slate-700 leading-tight">Semua</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 space-y-5 pb-4">

            <!-- ================================================================
                 FLASH SALE (diambil otomatis dari $produks Go, maks 6 item)
                 ================================================================ -->
            @if (count($produks) > 0)
                <section id="flash-sale"
                    class="reveal bg-white rounded-lg border border-slate-200/70 overflow-hidden shadow-xs">
                    <div class="px-4 sm:px-5 py-3.5 flex items-center justify-between border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span
                                class="text-base sm:text-lg font-extrabold tracking-tight text-shopee flex items-center gap-1">
                                F<svg class="w-4 h-4 -mx-0.5 fill-shopee" viewBox="0 0 24 24">
                                    <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z" />
                                </svg>ASH SALE
                            </span>
                            <div class="flex items-center gap-1 text-xs font-bold tabular-nums"
                                aria-label="Hitung mundur Flash Sale">
                                <span id="fs-jam"
                                    class="bg-slate-900 text-white px-1.5 py-0.5 rounded min-w-[26px] text-center">02</span>
                                <span class="text-slate-900">:</span>
                                <span id="fs-menit"
                                    class="bg-slate-900 text-white px-1.5 py-0.5 rounded min-w-[26px] text-center">14</span>
                                <span class="text-slate-900">:</span>
                                <span id="fs-detik"
                                    class="bg-slate-900 text-white px-1.5 py-0.5 rounded min-w-[26px] text-center">38</span>
                            </div>
                        </div>
                        <a href="#rekomendasi"
                            class="text-xs sm:text-sm font-medium text-shopee hover:underline flex items-center gap-0.5">
                            Lihat Semua
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>

                    <div
                        class="grid grid-flow-col auto-cols-[150px] sm:auto-cols-[175px] lg:grid-flow-row lg:grid-cols-6 gap-2.5 sm:gap-3 p-3.5 sm:p-4 overflow-x-auto no-scrollbar">
                        @foreach (array_slice($produks, 0, 6) as $produk)
                            @php
                                                        $stok = (int) ($produk['stok'] ?? 0);
                                $habis = $stok <= 0;
                            @endphp
                            <a href="{{ route('produk.show', $produk['id']) }}"
                                class="group flex flex-col items-center p-2 rounded-lg hover:bg-slate-50 transition {{ $habis ? 'opacity-85' : '' }}">
                                <div class="relative w-full aspect-square bg-slate-100 rounded-md overflow-hidden">
                                    @if (!empty($produk['gambar']))
                                        @php
                                                                        $srcGambar = str_starts_with($produk['gambar'], 'http')
                                            ? $produk['gambar']
                                            : 'http://127.0.0.1:8080/' . ltrim($produk['gambar'], '/');
                                        @endphp
                                        <img src="{{ $srcGambar }}" alt="{{ $produk['nama_produk'] ?? 'Produk' }}"
                                            class="w-full h-full object-cover {{ $habis ? 'grayscale opacity-75' : 'group-hover:scale-105' }} transition-transform duration-300">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 text-xs font-medium">
                                            Tidak ada foto
                                        </div>
                                    @endif

                                    @if ($habis)
                                        <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                            <span
                                                class="w-14 h-14 rounded-full bg-black/75 text-white text-[11px] font-bold uppercase tracking-wider flex items-center justify-center border border-white/25">
                                                Habis
                                            </span>
                                        </div>
                                    @endif

                                    <span
                                        class="absolute top-2 left-0 bg-shopee text-white text-[10px] font-bold px-2 py-0.5 rounded-r">Star+</span>
                                </div>
                                <p class="text-[12px] text-slate-700 line-clamp-1 w-full text-center mt-2">
                                    {{ $produk['nama_produk'] ?? 'Tanpa Nama' }}
                                </p>
                                <p
                                    class="text-[15px] font-bold {{ $habis ? 'text-slate-400' : 'text-shopee' }} mt-0.5 tabular-nums">
                                    Rp {{ number_format($produk['harga'] ?? 0, 0, ',', '.') }}
                                </p>
                                <div
                                    class="w-full h-4 rounded-full {{ $habis ? 'bg-slate-200' : 'bg-orange-100' }} relative overflow-hidden mt-1.5">
                                    @if (!$habis)
                                        <div class="h-full bg-gradient-to-r from-[#EE4D2D] to-[#FF8042] rounded-full"
                                            style="width: 70%"></div>
                                    @endif
                                    <span
                                        class="absolute inset-0 flex items-center justify-center text-[9px] font-bold {{ $habis ? 'text-slate-500' : 'text-white drop-shadow-xs' }} uppercase tracking-wider">
                                        {{ $habis ? 'Habis' : 'Stok ' . $stok }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- ================================================================
                 STRIP KATEGORI, URUTKAN & SEMUA PRODUK
                 ================================================================ -->
            <section id="rekomendasi" class="space-y-4">
                <div class="bg-white rounded-lg border border-slate-200/70 shadow-xs p-3 sm:p-4 space-y-3">
                    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5">
                        <button type="button" data-filter="semua"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-shopee text-white shadow-xs transition">Semua</button>
                        <button type="button" data-filter="audio"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium bg-slate-100 text-slate-700 hover:bg-shopee-soft hover:text-shopee transition">Audio</button>
                        <button type="button" data-filter="aksesoris"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium bg-slate-100 text-slate-700 hover:bg-shopee-soft hover:text-shopee transition">Jam
                            & Aksesoris</button>
                        <button type="button" data-filter="tas"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium bg-slate-100 text-slate-700 hover:bg-shopee-soft hover:text-shopee transition">Tas
                            & Dompet</button>
                        <button type="button" data-filter="rumah"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium bg-slate-100 text-slate-700 hover:bg-shopee-soft hover:text-shopee transition">Rumah
                            Tangga</button>
                        <button type="button" data-filter="footwear"
                            class="cat-btn shrink-0 px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium bg-slate-100 text-slate-700 hover:bg-shopee-soft hover:text-shopee transition">Sepatu</button>
                    </div>

                    <div
                        class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 hidden sm:inline">Urutkan</span>
                            <button type="button" data-sort="terkait"
                                class="sort-btn px-3 py-1.5 rounded bg-shopee text-white font-semibold transition">Terkait</button>
                            <button type="button" data-sort="terlaris"
                                class="sort-btn px-3 py-1.5 rounded bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Terlaris</button>
                            <button type="button" data-sort="termurah"
                                class="sort-btn px-3 py-1.5 rounded bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Harga
                                Termurah</button>
                        </div>
                        <span id="produkCount" class="text-slate-500 font-medium">Menampilkan {{ count($produks) }}
                            produk</span>
                    </div>
                </div>

                @if (count($produks) > 0)
                    <div id="gridProduk"
                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-3">
                        @foreach ($produks as $produk)
                            @php
                                                        $stok = (int) ($produk['stok'] ?? 0);
                                $habis = $stok <= 0;
                            @endphp
                            <a href="{{ route('produk.show', $produk['id']) }}"
                                data-cat="{{ $produk['kategori'] ?? 'semua' }}" data-price="{{ $produk['harga'] ?? 0 }}"
                                data-sold="{{ $produk['terjual'] ?? 0 }}"
                                class="produk-card reveal group bg-white rounded-lg border border-transparent hover:border-shopee shadow-xs hover:shadow-md transition-all flex flex-col overflow-hidden {{ $habis ? 'opacity-90' : '' }}">

                                <div class="relative aspect-square bg-slate-100 overflow-hidden">
                                    @if (!empty($produk['gambar']))
                                        @php
                                                                        $srcGambar = str_starts_with($produk['gambar'], 'http')
                                            ? $produk['gambar']
                                            : 'http://127.0.0.1:8080/' . ltrim($produk['gambar'], '/');
                                        @endphp
                                        <img src="{{ $srcGambar }}" alt="{{ $produk['nama_produk'] ?? 'Produk' }}"
                                            class="w-full h-full object-cover {{ $habis ? 'grayscale opacity-75' : 'group-hover:scale-105' }} transition-transform duration-300">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400 text-xs font-medium">
                                            Tidak ada foto
                                        </div>
                                    @endif

                                    @if ($habis)
                                        <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                            <span
                                                class="w-16 h-16 rounded-full bg-black/75 text-white text-xs font-bold uppercase tracking-wider flex items-center justify-center border border-white/25">
                                                Habis
                                            </span>
                                        </div>
                                    @endif

                                    <span
                                        class="absolute top-2 left-0 bg-shopee text-white text-[10px] font-bold px-2 py-0.5 rounded-r">Star+</span>
                                </div>

                                <div class="p-3 flex flex-col flex-1 justify-between gap-2">
                                    <div>
                                        <h2
                                            class="text-[13px] text-slate-800 leading-snug line-clamp-2 group-hover:text-shopee transition-colors">
                                            {{ $produk['nama_produk'] ?? 'Tanpa Nama' }}
                                        </h2>
                                        <div class="flex items-center gap-1 mt-1.5">
                                            <span
                                                class="text-[9px] font-semibold px-1 py-0.5 border border-emerald-500 text-emerald-600 rounded-[2px]">Gratis
                                                Ongkir</span>
                                            <span
                                                class="text-[9px] font-semibold px-1 py-0.5 border border-shopee text-shopee rounded-[2px]">COD</span>
                                        </div>
                                    </div>
                                    <div class="pt-1 space-y-1">
                                        <p
                                            class="text-[15px] font-bold {{ $habis ? 'text-slate-400' : 'text-shopee' }} tracking-tight tabular-nums">
                                            Rp {{ number_format($produk['harga'] ?? 0, 0, ',', '.') }}
                                        </p>
                                        <div class="flex items-center justify-between text-[10px] text-slate-500">
                                            <span class="inline-flex items-center gap-0.5">
                                                <span class="text-amber-400">★</span> 4.9 • {{ $produk['terjual'] ?? 0
                                                }} terjual
                                            </span>
                                            <span class="{{ $habis ? 'font-bold text-red-600' : '' }}">
                                                {{ $habis ? 'Habis' : 'Stok ' . $stok }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div id="emptySearch"
                        class="hidden bg-white rounded-lg border border-slate-200/70 p-12 text-center">
                        <p class="text-sm font-semibold text-slate-800">Produk tidak ditemukan</p>
                        <p class="text-xs text-slate-500 mt-1">Coba pilih kategori lain atau gunakan kata kunci yang
                            lebih umum.</p>
                    </div>
                @else
                    <div id="emptySearch" class="bg-white rounded-lg border border-slate-200/70 p-12 text-center">
                        <p class="text-sm font-semibold text-slate-800">Belum ada produk</p>
                        <p class="text-xs text-slate-500 mt-1">Tambahkan produk lewat API atau coba lagi nanti.</p>
                    </div>
                @endif
            </section>

            <!-- ================================================================
                 JAMINAN LAYANAN
                 ================================================================ -->
            <section id="keunggulan" class="reveal grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div class="bg-white rounded-lg border border-slate-200/70 p-4 flex items-center gap-3.5">
                    <span
                        class="w-10 h-10 rounded-full bg-shopee-soft text-shopee flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-slate-900">100% Transaksi Aman</p>
                        <p class="text-[11px] text-slate-500">Dana diteruskan setelah paket diterima.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg border border-slate-200/70 p-4 flex items-center gap-3.5">
                    <span
                        class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Gratis Ongkir Se-Indonesia</p>
                        <p class="text-[11px] text-slate-500">Pengiriman cepat reguler & instant.</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg border border-slate-200/70 p-4 flex items-center gap-3.5">
                    <span
                        class="w-10 h-10 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Garansi Pengembalian</p>
                        <p class="text-[11px] text-slate-500">Bebas tukar barang jika tidak sesuai.</p>
                    </div>
                </div>
            </section>
        </div>

    </main>
@endsection