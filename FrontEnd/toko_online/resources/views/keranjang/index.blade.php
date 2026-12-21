@extends('layouts.app')
<title>Keranjang Belanja — PasarKita</title>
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
</style>
</head>

<body class="min-h-screen flex flex-col bg-[#F5F5F5] text-slate-800 font-sans antialiased overflow-x-hidden pb-32">

    {{-- Header Shopee Khusus Keranjang --}}
    <header class="sticky top-0 z-40 shopee-header text-white shadow-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="../home.blade.php" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-white text-shopee flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 2a4 4 0 0 0-4 4H5a1 1 0 0 0-1 1.08l1.2 13A2 2 0 0 0 7.19 22h9.62a2 2 0 0 0 1.99-1.92l1.2-13A1 1 0 0 0 19 6h-3a4 4 0 0 0-4-4Zm0 2a2 2 0 0 1 2 2h-4a2 2 0 0 1 2-2Z" />
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight">PasarKita</span>
                <span class="w-px h-5 bg-white/40 hidden sm:block"></span>
                <span class="text-sm sm:text-base font-medium hidden sm:block">Keranjang Belanja</span>
            </a>

            <button type="button" id="toggleEmptyPreview"
                class="text-[11px] sm:text-xs font-semibold bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-full transition">
                Lihat Empty State
            </button>
        </div>
    </header>

    @section('content')
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-4 flex-1">

        {{-- Banner Gratis Ongkir ala Shopee --}}
        <div
            class="reveal bg-emerald-50 border border-emerald-200/80 rounded-lg px-4 py-2.5 flex items-center gap-2.5 text-xs sm:text-sm text-emerald-800">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
            </svg>
            <span>Kamu berhak menikmati <strong>Voucher Gratis Ongkir Rp 0</strong> untuk semua item di
                keranjang!</span>
        </div>

        {{-- Konten Keranjang Berisi --}}
        <div id="cartFilled" class="reveal grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Kolom Kiri: Daftar Item Keranjang --}}
            <div class="lg:col-span-8 space-y-3">

                {{-- Header Kolom Desktop --}}
                <div
                    class="hidden sm:grid grid-cols-12 items-center bg-white rounded-lg border border-slate-200/70 px-5 py-3 text-xs font-medium text-slate-500 shadow-xs">
                    <div class="col-span-6 flex items-center gap-3">
                        <input id="selectAll" type="checkbox" checked
                            class="w-4 h-4 accent-shopee rounded cursor-pointer">
                        <span>Produk</span>
                    </div>
                    <div class="col-span-2 text-center">Harga Satuan</div>
                    <div class="col-span-2 text-center">Kuantitas</div>
                    <div class="col-span-2 text-right">Total Harga</div>
                </div>

                {{-- Grup Toko: PasarKita Official --}}
                <div
                    class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden divide-y divide-slate-100">
                    <div class="px-4 sm:px-5 py-3 flex items-center gap-2.5 bg-slate-50/70">
                        <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                        <span class="text-xs sm:text-sm font-bold text-slate-900">PasarKita Official Store</span>
                    </div>

                    {{-- Item 1 (Backend Go: keranjang -> user_id, produk_id, jumlah) --}}
                    <div class="cart-item p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center" data-id="1"
                        data-price="489000" data-qty="1">
                        <div class="sm:col-span-6 flex items-center gap-3">
                            <input type="checkbox" checked
                                class="item-check w-4 h-4 accent-shopee rounded cursor-pointer shrink-0">
                            <a href="../produk/show.blade.php"
                                class="w-20 h-20 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0">
                                <svg viewBox="0 0 120 120" class="w-full h-full">
                                    <rect width="120" height="120" fill="#ECEFF4" />
                                    <path d="M34 64C34 44 45 31 60 31C75 31 86 44 86 64" stroke="#1E293B"
                                        stroke-width="7" fill="none" />
                                    <rect x="26" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                                    <rect x="80" y="58" width="14" height="29" rx="7" fill="#0F172A" />
                                    <rect x="32" y="62" width="6" height="21" rx="3" fill="#EE4D2D" />
                                    <rect x="82" y="62" width="6" height="21" rx="3" fill="#EE4D2D" />
                                </svg>
                            </a>
                            <div class="min-w-0">
                                <a href="{{ route('produk.show') }}"
                                    class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2 hover:text-shopee transition-colors">
                                    Headphone Wireless Studio ANC Minimalist Matte Black
                                </a>
                                <span
                                    class="inline-block mt-1 text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Varian:
                                    Matte Black</span>
                                {{-- Form Hapus (Laravel: @csrf @method('DELETE') ke endpoint Delete Go) --}}
                                <form action="#" method="POST" class="mt-1.5">
                                    <button type="button"
                                        class="btn-hapus text-xs text-slate-400 hover:text-red-600 transition-colors">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <div class="hidden sm:block sm:col-span-2 text-center text-xs text-slate-600 tabular-nums">
                            Rp 489.000
                        </div>

                        <div class="sm:col-span-2 flex items-center justify-between sm:justify-center gap-3">
                            {{-- Form + / - (Laravel: kirim action="kurang" / action="tambah" ke Go Update API) --}}
                            <div class="inline-flex items-center border border-slate-300 rounded overflow-hidden">
                                <button type="button"
                                    class="btn-minus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-medium">−</button>
                                <span
                                    class="item-qty w-10 text-center text-sm font-semibold text-slate-900 tabular-nums">1</span>
                                <button type="button"
                                    class="btn-plus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-medium">+</button>
                            </div>
                            <span class="sm:hidden item-subtotal text-sm font-bold text-shopee tabular-nums">Rp
                                489.000</span>
                        </div>

                        <div
                            class="hidden sm:block sm:col-span-2 text-right item-subtotal text-sm font-bold text-shopee tabular-nums">
                            Rp 489.000
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Belanja Sticky --}}
            <aside
                class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900">Ringkasan Belanja</h2>

                <div class="space-y-2.5 text-sm pb-4 border-b border-slate-100">
                    <div class="flex justify-between text-slate-500">
                        <span id="summaryLabel">Total Harga (3 barang)</span>
                        <span id="summarySubtotal" class="text-slate-900 font-medium tabular-nums">Rp 1.187.000</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Ongkos Kirim</span>
                        <span class="text-emerald-600 font-semibold">Gratis</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Diskon Voucher</span>
                        <span class="text-shopee font-medium tabular-nums">-Rp 0</span>
                    </div>
                </div>

                <div class="flex items-baseline justify-between">
                    <span class="text-sm font-semibold text-slate-700">Total Tagihan</span>
                    <span id="summaryTotal" class="text-xl font-extrabold tracking-tight text-shopee tabular-nums">Rp
                        1.187.000</span>
                </div>

                <a href=""
                    class="w-full h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold flex items-center justify-center shadow-sm transition active:scale-[0.98]">
                    Checkout Sekarang
                </a>
                <a href="../home.blade.php"
                    class="block text-center text-xs font-medium text-slate-500 hover:text-shopee transition">
                    Lanjut Belanja Produk Lain
                </a>
            </aside>
        </div>

        {{-- Empty State Keranjang Kosong --}}
        <div id="cartEmpty"
            class="hidden bg-white rounded-xl border border-slate-200/70 shadow-xs px-6 py-16 text-center max-w-xl mx-auto">
            <div
                class="w-20 h-20 rounded-full bg-shopee-soft text-shopee mx-auto flex items-center justify-center mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Keranjang Belanjamu Kosong</h2>
            <p class="text-sm text-slate-500 mt-1.5 max-w-sm mx-auto">
                Yuk temukan produk impianmu dengan promo gratis ongkir dan diskon spesial hari ini!
            </p>
            <a href="../home.blade.php"
                class="inline-flex items-center justify-center mt-6 h-11 px-7 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-95">
                Belanja Sekarang
            </a>
        </div>
    </main>
    {{-- @endsection --}}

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
        <a href="index.blade.php"
            class="relative flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-shopee bg-shopee-soft transition-all active:scale-95">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 0 0-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 0 0 0-1.5H5.378A2.25 2.25 0 0 1 7.5 15h11.218a.75.75 0 0 0 .674-.421 60.358 60.358 0 0 0 2.96-7.228.75.75 0 0 0-.525-.965A60.864 60.864 0 0 0 5.68 4.509l-.232-.867A1.875 1.875 0 0 0 3.636 2.25H2.25ZM3.75 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM16.5 20.25a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z" />
            </svg>
            <span id="navBadge"
                class="absolute top-1 right-4 min-w-[16px] h-[16px] px-1 rounded-full bg-shopee text-white text-[9px] font-bold flex items-center justify-center tabular-nums">3</span>
            <span class="text-[10px] sm:text-[11px] font-semibold mt-0.5">Keranjang</span>
        </a>
        <a href="../pesanan/index.blade.php"
            class="flex flex-col items-center justify-center w-[72px] sm:w-[88px] py-1.5 rounded-xl text-slate-600 hover:text-shopee hover:bg-shopee-soft/60 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
            </svg>
            <span class="text-[10px] sm:text-[11px] font-medium mt-0.5">Pesanan</span>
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

            const formatRupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
            const filledEl = document.getElementById('cartFilled');
            const emptyEl = document.getElementById('cartEmpty');
            const toggleBtn = document.getElementById('toggleEmptyPreview');
            const selectAll = document.getElementById('selectAll');
            const navBadge = document.getElementById('navBadge');

            function recalc() {
                const items = Array.from(document.querySelectorAll('.cart-item'));
                if (items.length === 0) {
                    filledEl.classList.add('hidden');
                    emptyEl.classList.remove('hidden');
                    navBadge.textContent = '0';
                    return;
                }
                let totalQty = 0;
                let totalPrice = 0;
                let badgeTotal = 0;

                items.forEach(item => {
                    const price = Number(item.dataset.price);
                    const qty = Number(item.dataset.qty);
                    const sub = price * qty;
                    badgeTotal += qty;
                    item.querySelector('.item-qty').textContent = qty;
                    item.querySelectorAll('.item-subtotal').forEach(el => el.textContent = formatRupiah(sub));
                    if (item.querySelector('.item-check').checked) {
                        totalQty += qty;
                        totalPrice += sub;
                    }
                });

                navBadge.textContent = badgeTotal;
                document.getElementById('summaryLabel').textContent = `Total Harga (${totalQty} barang)`;
                document.getElementById('summarySubtotal').textContent = formatRupiah(totalPrice);
                document.getElementById('summaryTotal').textContent = formatRupiah(totalPrice);
            }

            document.querySelectorAll('.cart-item').forEach(item => {
                item.querySelector('.btn-plus').addEventListener('click', () => {
                    item.dataset.qty = Number(item.dataset.qty) + 1;
                    recalc();
                });
                item.querySelector('.btn-minus').addEventListener('click', () => {
                    const next = Number(item.dataset.qty) - 1;
                    if (next <= 0) {
                        item.remove();
                    } else {
                        item.dataset.qty = next;
                    }
                    recalc();
                });
                item.querySelector('.btn-hapus').addEventListener('click', () => {
                    item.remove();
                    recalc();
                });
                item.querySelector('.item-check').addEventListener('change', recalc);
            });

            selectAll?.addEventListener('change', () => {
                document.querySelectorAll('.item-check').forEach(c => c.checked = selectAll.checked);
                recalc();
            });

            let forcingEmpty = false;
            toggleBtn.addEventListener('click', () => {
                forcingEmpty = !forcingEmpty;
                filledEl.classList.toggle('hidden', forcingEmpty);
                emptyEl.classList.toggle('hidden', !forcingEmpty);
                toggleBtn.textContent = forcingEmpty ? 'Kembali ke Keranjang' : 'Lihat Empty State';
            });

            recalc();
        });
    </script>
</body>

</html>