{{-- Mewarisi kerangka utama (head, header, bottom nav, modal flash) dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Membuka blok konten yang akan dimasukkan ke @yield('content') di layout utama --}}
@section('content')
    {{-- Blok PHP awal untuk menyiapkan nilai default dan menghitung ringkasan awal --}}
    @php
        // Pastikan variabel $items selalu berbentuk array agar @foreach tidak error jika kosong
        $items = $items ?? [];

        // Fungsi helper untuk mengubah path gambar lokal menjadi URL penuh server Go
        $urlGambar = function ($path) {
            // Jika path kosong atau bukan string, kembalikan string kosong
            if (empty($path) || !is_string($path)) {
                return '';
            }
            // Hapus spasi berlebih di awal dan akhir path
            $path = trim($path);
            // Jika setelah di-trim hasilnya kosong, kembalikan string kosong
            if ($path === '') {
                return '';
            }
            // Jika sudah diawali http gunakan langsung, jika belum tambahkan URL dasar backend Go
            return str_starts_with($path, 'http') ? $path : 'http://localhost:8080/' . ltrim($path, '/');
        };

        // Hitung total kuantitas seluruh barang di keranjang untuk tampilan awal
        $totalAwalQty = collect($items)->sum(fn($row) => max(1, (int) ($row['jumlah'] ?? ($row['Jumlah'] ?? 1))));

        // Hitung total harga seluruh barang di keranjang untuk tampilan awal
        $totalAwalHarga = collect($items)->sum(function ($row) {
            // Ambil objek produk dari key huruf kecil atau kapital
            $produk = $row['produk'] ?? ($row['Produk'] ?? []);
            // Ambil harga satuan produk sebagai integer
            $harga = (int) ($produk['harga'] ?? ($row['harga'] ?? 0));
            // Ambil jumlah barang (minimal 1)
            $qty = max(1, (int) ($row['jumlah'] ?? ($row['Jumlah'] ?? 1)));
            // Kembalikan subtotal baris (harga x qty)
            return $harga * $qty;
        });

        // Biaya layanan Rp 1.000 jika ada barang, 0 jika keranjang kosong
        $biayaLayanan = $totalAwalQty > 0 ? 1000 : 0;
        // Total tagihan awal = total harga barang + biaya layanan
        $totalTagihanAwal = $totalAwalHarga + $biayaLayanan;
    @endphp

    {{-- Kontainer utama halaman keranjang --}}
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-4 flex-1">

        {{-- Tampilkan isi keranjang hanya jika jumlah item lebih dari 0 --}}
        @if (count($items) > 0)
            {{-- Banner info gratis ongkir --}}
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

            {{-- Grid 2 kolom utama: daftar produk (kiri 8/12) + ringkasan belanja (kanan 4/12) --}}
            <div id="cartFilled" class="reveal grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                {{-- Kolom kiri: daftar item keranjang --}}
                <div class="lg:col-span-8 space-y-3">

                    {{-- Header kolom tabel (hanya tampil di layar desktop sm ke atas) --}}
                    <div
                        class="hidden sm:grid grid-cols-12 items-center bg-white rounded-lg border border-slate-200/70 px-5 py-3 text-xs font-medium text-slate-500 shadow-xs">
                        {{-- Checkbox pilih semua produk --}}
                        <div class="col-span-6 flex items-center gap-3">
                            <input id="selectAll" type="checkbox" checked
                                class="w-4 h-4 accent-shopee rounded cursor-pointer">
                            <span>Produk</span>
                        </div>
                        <div class="col-span-2 text-center">Harga Satuan</div>
                        <div class="col-span-2 text-center">Kuantitas</div>
                        <div class="col-span-2 text-right">Total Harga</div>
                    </div>

                    {{-- Kartu grup toko --}}
                    <div
                        class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden divide-y divide-slate-100">
                        {{-- Header nama toko --}}
                        <div class="px-4 sm:px-5 py-3 flex items-center gap-2.5 bg-slate-50/70">
                            <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-900">PasarKita Official Store</span>
                        </div>

                        {{-- Looping seluruh item di keranjang --}}
                        @forelse ($items as $item)
                            @php
                                // Ambil objek produk (dukung key huruf kecil maupun kapital)
                                $produk = $item['produk'] ?? ($item['Produk'] ?? []);
                                // Ambil ID produk untuk tautan detail, hapus DB, dan update qty DB
                                $produkId = $produk['id'] ?? ($produk['ID'] ?? ($item['produk_id'] ?? null));
                                // Ambil ID baris keranjang
                                $cartId = $item['id'] ?? ($item['ID'] ?? '');
                                // Ambil harga satuan produk
                                $harga = (int) ($produk['harga'] ?? ($item['harga'] ?? 0));
                                // Ambil kuantitas saat ini (minimal 1)
                                $qty = max(1, (int) ($item['jumlah'] ?? ($item['Jumlah'] ?? 1)));
                                // Hitung subtotal untuk baris produk ini
                                $subtotal = $harga * $qty;
                                // Ambil nama produk
                                $namaProduk = $produk['nama_produk'] ?? ($item['nama_produk'] ?? 'Produk');
                                $stok = (int) ($produk['stok'] ?? 0);
                                // Bentuk URL gambar utama produk
                                $gambar = $urlGambar($produk['gambar'] ?? ($produk['Gambar'] ?? ''));

                                // Jika gambar utama kosong, coba ambil dari gambar variasi pertama
                                if ($gambar === '' && !empty($produk['variasi']) && is_array($produk['variasi'])) {
                                    $rawVariasi = $produk['variasi'];
                                    $firstVar = reset($rawVariasi);
                                    $gambar = is_array($firstVar)
                                        ? $urlGambar($firstVar['gambar'] ?? '')
                                        : $urlGambar($firstVar);
                                }
                            @endphp

                            {{-- Baris 1 item keranjang: simpan data-id, data-produk-id, data-price, dan data-qty untuk dibaca JS --}}
                            <div class="cart-item p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center"
                                data-id="{{ $cartId }}" data-produk-id="{{ $produkId }}"
                                data-price="{{ $harga }}" data-qty="{{ $qty }}">

                                {{-- Kolom 1: checkbox + thumbnail + nama produk + tombol hapus --}}
                                <div class="sm:col-span-6 flex items-center gap-3">
                                    {{-- Checkbox item yang terhubung ke form checkoutForm lewat atribut form="" --}}
                                    <input type="checkbox" name="keranjang_ids[]" value="{{ $cartId }}"
                                        form="checkoutForm" checked
                                        class="item-check w-4 h-4 accent-shopee rounded cursor-pointer shrink-0">

                                    {{-- Thumbnail gambar produk yang mengarah ke halaman detail produk --}}
                                    @if ($produkId)
                                        <a href="{{ route('produk.show', $produkId) }}"
                                            class="w-20 h-20 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0 flex items-center justify-center">
                                            @if ($gambar !== '')
                                                <img src="{{ $gambar }}" alt="{{ $namaProduk }}"
                                                    class="w-full h-full object-cover"
                                                    onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                                            @endif
                                            {{-- Ikon placeholder jika gambar gagal dimuat atau kosong --}}
                                            <svg class="w-8 h-8 text-slate-400 {{ $gambar !== '' ? 'hidden' : '' }}"
                                                fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                            </svg>
                                        </a>
                                    @endif

                                    {{-- Nama produk, varian, dan tombol hapus manual --}}
                                    <div class="min-w-0">
                                        @if ($produkId)
                                            <a href="{{ route('produk.show', $produkId) }}"
                                                class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2 hover:text-shopee transition-colors">
                                                {{ $namaProduk }}
                                            </a>
                                        @else
                                            <span class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">
                                                {{ $namaProduk }}
                                            </span>
                                        @endif

                                        {{-- Tampilkan label varian hanya jika variabel $varian tersedia --}}
                                        @if (!empty($varian))
                                            <span
                                                class="inline-block mt-1 text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                                Varian: {{ $varian }}
                                            </span>
                                        @endif

                                        {{-- Form hapus manual satu item dari keranjang --}}
                                        <form action="{{ route('keranjang.destroy') }}" method="post" class="mt-1.5">
                                            {{-- Token CSRF untuk keamanan request DELETE --}}
                                            @csrf
                                            {{-- Spoofing method HTTP menjadi DELETE --}}
                                            @method('DELETE')
                                            {{-- Mengirim produk_id yang akan dihapus --}}
                                            <input type="number" name="produk_id" value="{{ $produkId }}" hidden>
                                            <button type="submit"
                                                class="text-xs text-slate-400 hover:text-red-600 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                {{-- Kolom 2: harga satuan --}}
                                <div class="hidden sm:block sm:col-span-2 text-center text-xs text-slate-600 tabular-nums">
                                    Rp {{ number_format($harga, 0, ',', '.') }}
                                </div>

                                {{-- Kolom 3: kontrol kuantitas (- / angka / +) --}}
                                <div class="inline-flex items-center border border-slate-300 rounded overflow-hidden"
                                    data-stok="{{ $stok }}">
                                    {{-- Tombol kurangi qty --}}
                                    <button type="button"
                                        class="btn-minus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-medium">−</button>

                                    {{-- Angka qty yang tampil ke user --}}
                                    <span
                                        class="item-qty w-10 text-center text-sm font-semibold text-slate-900 tabular-nums">{{ $qty }}</span>

                                    {{-- Input hidden qty yang ikut terkirim saat Checkout --}}
                                    <input type="hidden" name="qty[{{ $cartId }}]" value="{{ $qty }}"
                                        form="checkoutForm" class="item-qty-input">

                                    {{-- Tombol tambah qty --}}
                                    <button type="button" @disabled($qty >= $stok)
                                        class="btn-plus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed font-medium">+</button>
                                </div>

                                {{-- Kolom 4: subtotal baris produk (desktop) --}}
                                <div
                                    class="hidden sm:block sm:col-span-2 text-right item-subtotal text-sm font-bold text-shopee tabular-nums">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @empty
                            {{-- Fallback jika array $items kosong --}}
                            <div class="p-8 text-center text-sm text-slate-500">
                                Tidak ada item di keranjang.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Kolom kanan: Ringkasan Belanja (sticky saat di-scroll di desktop) --}}
                <aside
                    class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold text-slate-900">Ringkasan Belanja</h2>

                    {{-- Rincian subtotal, ongkir, biaya layanan, dan diskon --}}
                    <div class="space-y-2.5 text-sm pb-4 border-b border-slate-100">
                        <div class="flex justify-between text-slate-500">
                            <span id="summaryLabel">Total Harga ({{ $totalAwalQty }} barang)</span>
                            <span id="summarySubtotal" class="text-slate-900 font-medium tabular-nums">
                                Rp {{ number_format($totalAwalHarga, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Ongkos Kirim</span>
                            <span class="text-emerald-600 font-semibold">Gratis</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Biaya Layanan</span>
                            <span id="summaryServiceFee" class="text-slate-900 font-medium tabular-nums">
                                Rp {{ number_format($biayaLayanan, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Diskon Voucher</span>
                            <span class="text-shopee font-medium tabular-nums">-Rp 0</span>
                        </div>
                    </div>

                    {{-- Baris total akhir yang harus dibayar --}}
                    <div class="flex items-baseline justify-between">
                        <span class="text-sm font-semibold text-slate-700">Total Tagihan</span>
                        <span id="summaryTotal" class="text-xl font-extrabold tracking-tight text-shopee tabular-nums">
                            Rp {{ number_format($totalTagihanAwal, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Form untuk menuju halaman checkout membawa keranjang_ids[] & qty[] yang dicentang --}}
                    <form id="checkoutForm" action="{{ route('pesanan.show') }}" method="GET">
                        @csrf
                        <button type="submit"
                            class="w-full h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold flex items-center justify-center shadow-sm transition active:scale-[0.98]">
                            Checkout Sekarang
                        </button>
                    </form>

                    {{-- Tautan kembali ke halaman utama untuk lanjut belanja --}}
                    <a href="{{ route('home') }}"
                        class="block text-center text-xs font-medium text-slate-500 hover:text-shopee transition">
                        Lanjut Belanja Produk Lain
                    </a>
                </aside>
            </div>
        @endif

        {{-- Tampilan kosong (empty state) jika tidak ada produk di keranjang --}}
        <div id="cartEmpty"
            class="{{ count($items) > 0 ? 'hidden' : '' }} bg-white rounded-xl border border-slate-200/70 shadow-xs px-6 py-16 text-center max-w-xl mx-auto">
            <div class="w-20 h-20 rounded-full bg-shopee-soft text-shopee mx-auto flex items-center justify-center mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Keranjang Belanjamu Kosong</h2>
            <p class="text-sm text-slate-500 mt-1.5 max-w-sm mx-auto">
                Yuk temukan produk impianmu dengan promo gratis ongkir dan diskon spesial hari ini!
            </p>
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center mt-6 h-11 px-7 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-95">
                Belanja Sekarang
            </a>
        </div>
    </main>

    {{-- Script interaktif untuk hitung ulang total dan sinkronisasi tambah/kurang/hapus ke database --}}
    <script>
        // Jalankan script setelah seluruh elemen HTML selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
            // Memunculkan elemen berkelas .reveal secara bertahap (animasi masuk)
            document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'),
                i * 60));

            // Konstanta biaya layanan tetap Rp 1.000
            const BIAYA_LAYANAN = 1000;
            // Fungsi helper untuk memformat angka ke format Rupiah Indonesia
            const formatRupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
            // Ambil elemen wadah keranjang terisi
            const filledEl = document.getElementById('cartFilled');
            // Ambil elemen wadah keranjang kosong
            const emptyEl = document.getElementById('cartEmpty');
            // Ambil checkbox "Pilih Semua"
            const selectAll = document.getElementById('selectAll');
            // Ambil elemen badge angka keranjang di navbar
            const navBadge = document.getElementById('navBadge');

            // Ambil CSRF token Laravel dari meta tag atau input hidden _token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                document.querySelector('input[name="_token"]')?.value;

            // Fungsi mengirim pembaruan jumlah (qty) ke route Laravel agar tersimpan permanen di DB
            async function syncQtyToDB(produkId, qty) {
                try {
                    // Kirim HTTP PUT ke route update keranjang Laravel (sesuaikan URL jika berbeda)
                    await fetch('/keranjang/update', {
                        // Gunakan method PUT (sesuaikan dengan route di web.php kamu)
                        method: 'PUT',
                        // Set header JSON dan sertakan token CSRF Laravel
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        // Kirim produk_id dan jumlah terbaru dalam format JSON
                        body: JSON.stringify({
                            produk_id: Number(produkId),
                            jumlah: Number(qty),
                        }),
                    });
                } catch (err) {
                    // Tampilkan pesan error di console browser jika koneksi gagal
                    console.error('Gagal update qty ke DB:', err);
                }
            }

            // Fungsi menghapus item dari database saat user menekan minus hingga qty menjadi 0
            async function deleteItemFromDB(produkId) {
                try {
                    // Kirim HTTP DELETE langsung ke route keranjang.destroy milik Laravel
                    await fetch('{{ route('keranjang.destroy') }}', {
                        // Gunakan method DELETE sesuai route Laravel
                        method: 'DELETE',
                        // Set header JSON dan sertakan token CSRF Laravel
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        // Kirim produk_id yang akan dihapus permanen dari DB
                        body: JSON.stringify({
                            produk_id: Number(produkId),
                        }),
                    });
                } catch (err) {
                    // Tampilkan pesan error di console browser jika koneksi gagal
                    console.error('Gagal hapus item dari DB:', err);
                }
            }

            // Fungsi menghitung ulang subtotal tiap baris, badge navbar, dan ringkasan belanja
            function recalc() {
                // Hentikan fungsi jika elemen wadah tidak ditemukan
                if (!filledEl || !emptyEl) return;

                // Ambil semua elemen baris produk yang masih ada di halaman
                const items = Array.from(document.querySelectorAll('.cart-item'));
                // Jika semua barang sudah terhapus, tampilkan empty state
                if (items.length === 0) {
                    filledEl.classList.add('hidden');
                    emptyEl.classList.remove('hidden');
                    if (navBadge) navBadge.textContent = '0';
                    return;
                }

                // Penampung total barang yang dicentang
                let totalQty = 0;
                // Penampung total harga barang yang dicentang
                let totalPrice = 0;
                // Penampung total seluruh barang di keranjang untuk badge navbar
                let badgeTotal = 0;

                // Loop setiap baris produk untuk memperbarui angka qty dan subtotal
                items.forEach(item => {
                    const price = Number(item.dataset.price || 0);
                    const qty = Math.max(1, Number(item.dataset.qty || 1));
                    const sub = price * qty;
                    badgeTotal += qty;

                    // Perbarui teks angka kuantitas yang terlihat
                    const qtyEl = item.querySelector('.item-qty');
                    if (qtyEl) qtyEl.textContent = qty;

                    // Perbarui nilai input hidden yang dikirim saat Checkout
                    const qtyInput = item.querySelector('.item-qty-input');
                    if (qtyInput) qtyInput.value = qty;

                    // Perbarui teks subtotal baris dalam format Rupiah
                    item.querySelectorAll('.item-subtotal').forEach(el => {
                        el.textContent = formatRupiah(sub);
                    });

                    // Tambahkan ke ringkasan hanya jika checkbox produk ini dicentang
                    const check = item.querySelector('.item-check');
                    if (check && check.checked) {
                        totalQty += qty;
                        totalPrice += sub;
                    }
                });

                // Perbarui angka badge di navbar
                if (navBadge) navBadge.textContent = badgeTotal;

                // Biaya layanan hanya dihitung jika minimal ada 1 barang yang dicentang
                const serviceFee = totalQty > 0 ? BIAYA_LAYANAN : 0;
                // Total akhir = subtotal barang dicentang + biaya layanan
                const grandTotal = totalPrice + serviceFee;

                // Perbarui seluruh teks pada panel Ringkasan Belanja
                const summaryLabel = document.getElementById('summaryLabel');
                const summarySubtotal = document.getElementById('summarySubtotal');
                const summaryServiceFee = document.getElementById('summaryServiceFee');
                const summaryTotal = document.getElementById('summaryTotal');

                if (summaryLabel) summaryLabel.textContent = `Total Harga (${totalQty} barang)`;
                if (summarySubtotal) summarySubtotal.textContent = formatRupiah(totalPrice);
                if (summaryServiceFee) summaryServiceFee.textContent = formatRupiah(serviceFee);
                if (summaryTotal) summaryTotal.textContent = formatRupiah(grandTotal);
            }

            // Pasang event listener klik ke tombol +, -, dan checkbox pada setiap item keranjang
            document.querySelectorAll('.cart-item').forEach(item => {
                const btnPlus = item.querySelector('.btn-plus');
                const btnMinus = item.querySelector('.btn-minus');
                const check = item.querySelector('.item-check');
                // Ambil ID produk dari atribut data-produk-id untuk dikirim ke fetch()
                const produkId = item.dataset.produkId;

                // Saat tombol + diklik
                btnPlus?.addEventListener('click', () => {
                    // Tambah kuantitas saat ini sebanyak 1
                    const next = Number(item.dataset.qty || 1) + 1;
                    // Simpan angka baru ke atribut data-qty
                    item.dataset.qty = next;
                    // Hitung ulang tampilan harga & ringkasan belanja secara instan
                    recalc();
                    // Kirim perubahan qty ke database agar tetap sama setelah refresh
                    syncQtyToDB(produkId, next);
                });

                // Saat tombol - diklik
                btnMinus?.addEventListener('click', () => {
                    // Kurangi kuantitas saat ini sebanyak 1
                    const next = Number(item.dataset.qty || 1) - 1;
                    // Jika hasilnya 0 atau kurang, hapus item dari layar dan database
                    if (next <= 0) {
                        item.remove();
                        deleteItemFromDB(produkId);
                    } else {
                        // Jika masih >= 1, perbarui tampilan dan simpan qty baru ke DB
                        item.dataset.qty = next;
                        syncQtyToDB(produkId, next);
                    }
                    // Hitung ulang tampilan harga & ringkasan belanja
                    recalc();
                });

                // Saat checkbox item dicentang / dilepas, hitung ulang ringkasan belanja
                check?.addEventListener('change', recalc);
            });

            // Saat checkbox "Pilih Semua" diubah, samakan status seluruh checkbox item lalu hitung ulang
            selectAll?.addEventListener('change', () => {
                document.querySelectorAll('.item-check').forEach(c => c.checked = selectAll.checked);
                recalc();
            });

            // Jalankan perhitungan awal saat halaman pertama kali dibuka
            recalc();
        });
    </script>
@endsection
