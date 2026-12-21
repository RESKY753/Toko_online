<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Laravel: @extends('layouts.app') --}}
    <title>Checkout — PasarKita</title>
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

        /* Garis amplop merah-biru khas alamat pengiriman Shopee */
        .shopee-envelope-line {
            height: 3px;
            width: 100%;
            background-image: repeating-linear-gradient(45deg,
                    #6FA6D6 0px, #6FA6D6 33px,
                    transparent 33px, transparent 41px,
                    #F18D9B 41px, #F18D9B 74px,
                    transparent 74px, transparent 82px);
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
    </style>
</head>

<body class="min-h-screen flex flex-col bg-[#F5F5F5] text-slate-800 font-sans antialiased overflow-x-hidden pb-28">

    {{-- Header Checkout --}}
    <header class="sticky top-0 z-40 shopee-header text-white shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center gap-3">
            <a href="../keranjang/index.blade.php"
                class="inline-flex items-center gap-1.5 text-white hover:opacity-90 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <span class="text-lg font-extrabold tracking-tight">PasarKita</span>
            <span class="w-px h-5 bg-white/40"></span>
            <span class="text-sm sm:text-base font-medium">Checkout</span>
        </div>
    </header>

    {{-- @section('content') --}}
    {{-- Form Checkout (Sesuai tabel pesanans: user_id, produk_id, qty) --}}
    {{-- Laravel: <form action="{{ route('pesanan.store') }}" method="POST"> --}}
        <form id="checkoutForm" action="#" method="POST"
            class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 flex-1">
            {{-- @csrf --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                {{-- Kolom Kiri --}}
                <div class="lg:col-span-8 space-y-4">

                    {{-- 1. Alamat Pengiriman (Dengan garis amplop khas Shopee) --}}
                    <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                        <div class="shopee-envelope-line"></div>
                        <div class="p-5 sm:p-6 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-sm sm:text-base font-bold text-shopee flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd"
                                            d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Alamat Pengiriman
                                </h2>
                                <details class="text-xs">
                                    <summary
                                        class="list-none cursor-pointer font-semibold text-sky-700 hover:underline">
                                        Ubah Alamat</summary>
                                    <div class="mt-2"></div>
                                </details>
                            </div>

                            <div class="text-xs sm:text-sm space-y-1">
                                {{-- Diambil dari tabel users (username, no_hp, alamat) --}}
                                <p class="font-bold text-slate-900">Budi Santoso <span
                                        class="font-normal text-slate-500">(+62) 812-3456-7890</span></p>
                                <textarea name="alamat_pengiriman" rows="2" required
                                    class="w-full mt-2 p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 resize-none">Jl. Asia Afrika No. 12, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- 2. Produk Dipesan --}}
                    <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2">
                            <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                            <h2 class="text-xs sm:text-sm font-bold text-slate-900">PasarKita Official Store</h2>
                        </div>

                        <div class="divide-y divide-slate-100 px-5">
                            <div class="py-4 flex items-center gap-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#ECEFF4" />
                                        <path d="M34 64C34 44 45 31 60 31C75 31 86 44 86 64" stroke="#1E293B"
                                            stroke-width="7" fill="none" />
                                        <rect x="26" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                                        <rect x="80" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs sm:text-sm font-medium text-slate-900 truncate">Headphone Wireless
                                        Studio ANC Minimalist Matte Black</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Varian: Matte Black • Qty: 1</p>
                                </div>
                                <span class="text-sm font-bold text-slate-900 tabular-nums shrink-0">Rp 489.000</span>
                            </div>

                            <div class="py-4 flex items-center gap-4">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[#F2EFEA] shrink-0">
                                    <svg viewBox="0 0 120 120" class="w-full h-full">
                                        <rect width="120" height="120" fill="#F2EFEA" />
                                        <rect x="49" y="17" width="22" height="86" rx="4" fill="#78350F" />
                                        <circle cx="60" cy="60" r="24" fill="#FFFFFF" stroke="#94A3B8"
                                            stroke-width="3" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs sm:text-sm font-medium text-slate-900 truncate">Jam Tangan Analog
                                        Kulit Asli Chronograph Silver</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Strap: Cokelat Tua • Qty: 2</p>
                                </div>
                                <span class="text-sm font-bold text-slate-900 tabular-nums shrink-0">Rp 698.000</span>
                            </div>
                        </div>

                        {{-- Opsi Pengiriman & Catatan --}}
                        <div
                            class="bg-sky-50/40 border-t border-slate-100 p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block text-slate-600 font-medium mb-1.5">Pesan untuk Penjual</label>
                                <input type="text" name="catatan" placeholder="Opsional: tinggalkan pesan..."
                                    class="w-full h-9 px-3 rounded-md bg-white border border-slate-200 focus:outline-none focus:border-shopee">
                            </div>
                            <div>
                                <label class="block text-slate-600 font-medium mb-1.5">Opsi Pengiriman</label>
                                <select id="kurirSelect"
                                    class="w-full h-9 px-3 rounded-md bg-white border border-slate-200 font-medium text-slate-800 focus:outline-none focus:border-shopee">
                                    <option value="0">Reguler (2–4 hari) — Gratis Ongkir</option>
                                    <option value="15000">Instant Kurir (3 jam) — Rp 15.000</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    {{-- 3. Metode Pembayaran --}}
                    <section
                        class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-3">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">Metode Pembayaran</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="qris" checked class="sr-only peer">
                                <span
                                    class="flex items-center justify-center h-10 rounded-md border border-slate-200 peer-checked:border-shopee peer-checked:bg-shopee-soft peer-checked:text-shopee font-semibold transition">QRIS
                                    Instan</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="va" class="sr-only peer">
                                <span
                                    class="flex items-center justify-center h-10 rounded-md border border-slate-200 peer-checked:border-shopee peer-checked:bg-shopee-soft peer-checked:text-shopee font-semibold transition">Virtual
                                    Account</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="ewallet" class="sr-only peer">
                                <span
                                    class="flex items-center justify-center h-10 rounded-md border border-slate-200 peer-checked:border-shopee peer-checked:bg-shopee-soft peer-checked:text-shopee font-semibold transition">E-Wallet</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="metode" value="cod" class="sr-only peer">
                                <span
                                    class="flex items-center justify-center h-10 rounded-md border border-slate-200 peer-checked:border-shopee peer-checked:bg-shopee-soft peer-checked:text-shopee font-semibold transition">COD
                                    (Bayar di Tempat)</span>
                            </label>
                        </div>
                    </section>
                </div>

                {{-- Kolom Kanan: Ringkasan Pembayaran Sticky --}}
                <aside
                    class="reveal lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900">Rincian Pembayaran</h2>

                    <div class="space-y-2.5 text-sm pb-4 border-b border-slate-100">
                        <div class="flex justify-between text-slate-500">
                            <span>Subtotal Produk</span>
                            <span class="text-slate-900 tabular-nums">Rp 1.187.000</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Total Ongkos Kirim</span>
                            <span id="ongkirVal" class="text-emerald-600 font-semibold tabular-nums">Gratis</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Biaya Layanan</span>
                            <span class="text-slate-900 tabular-nums">Rp 1.000</span>
                        </div>
                    </div>

                    <div class="flex items-baseline justify-between">
                        <span class="text-sm font-semibold text-slate-700">Total Pembayaran</span>
                        <span id="grandTotal" class="text-xl font-extrabold tracking-tight text-shopee tabular-nums">Rp
                            1.188.000</span>
                    </div>

                    <button type="submit"
                        class="w-full h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                        Buat Pesanan
                    </button>
                    <p class="text-[11px] text-slate-500 text-center">Dengan menekan Buat Pesanan, kamu menyetujui
                        syarat &
                        ketentuan PasarKita.</p>
                </aside>
            </div>
        </form>
        {{-- @endsection --}}

        {{-- Toast Konfirmasi (Pengganti alert()) --}}
        <div id="orderToast"
            class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-emerald-600 text-white text-xs sm:text-sm font-semibold px-5 py-3 rounded-full shadow-lg opacity-0 pointer-events-none transition-all duration-300">
            Pesanan berhasil dibuat! Mengalihkan ke Riwayat Pesanan...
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
                document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'), i * 60));

                const kurirSelect = document.getElementById('kurirSelect');
                const ongkirVal = document.getElementById('ongkirVal');
                const grandTotal = document.getElementById('grandTotal');
                const subtotal = 1187000;
                const layanan = 1000;

                kurirSelect.addEventListener('change', () => {
                    const ongkir = Number(kurirSelect.value);
                    ongkirVal.textContent = ongkir === 0 ? 'Gratis' : 'Rp ' + ongkir.toLocaleString('id-ID');
                    ongkirVal.classList.toggle('text-emerald-600', ongkir === 0);
                    ongkirVal.classList.toggle('text-slate-900', ongkir > 0);
                    grandTotal.textContent = 'Rp ' + (subtotal + layanan + ongkir).toLocaleString('id-ID');
                });

                // Simulasi submit toast di preview (di Laravel biarkan form POST normal)
                const toast = document.getElementById('orderToast');
                document.getElementById('checkoutForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    toast.classList.remove('opacity-0', 'pointer-events-none');
                    setTimeout(() => toast.classList.add('opacity-0', 'pointer-events-none'), 2800);
                });
            });
        </script>
</body>

</html>