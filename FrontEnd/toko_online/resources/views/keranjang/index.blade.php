{{-- Mewarisi kerangka utama (head, header, bottom nav, modal flash) dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Membuka blok konten yang akan dimasukkan ke @yield('content') di layout utama --}}
@section('content')
        {{-- Membuka blok kode PHP di dalam Blade --}}
        @php
    // Memastikan $items selalu berbentuk array; kalau belum dikirim controller, fallback jadi []
    $items = $items ?? [];

    // Membuat fungsi bantu (closure) untuk mengubah path gambar dari DB menjadi URL penuh server Go
    $urlGambar = function ($path) {
        // Jika $path kosong atau bukan string (misal null/array), langsung kembalikan string kosong
        if (empty($path) || !is_string($path)) {
            // Hentikan fungsi dan kembalikan ''
            return '';
        } // Tutup pengecekan $path kosong/bukan string

        // Hapus spasi berlebih di awal/akhir path
        $path = trim($path);

        // Cek ulang setelah di-trim; jika kosong, kembalikan string kosong
        if ($path === '') {
            // Hentikan fungsi dan kembalikan ''
            return '';
        } // Tutup pengecekan string kosong setelah trim

        // Jika path sudah berawalan 'http' (URL penuh), pakai apa adanya; jika belum, tempelkan ke root server Go tanpa memaksa /uploads/
        return str_starts_with($path, 'http') ? $path : 'http://localhost:8080/' . ltrim($path, '/');
    }; // Tutup definisi fungsi $urlGambar (wajib pakai titik koma)

    // Hitung total awal kuantitas seluruh item untuk ringkasan awal (nilai 0 di DB sementara dinaikkan jadi 1 lewat max)
    $totalAwalQty = collect($items)->sum(fn($row) => max(1, (int) ($row['jumlah'] ?? ($row['Jumlah'] ?? 1))));

    // Hitung total awal harga seluruh item (harga satuan × jumlah) sebelum JS recalc() berjalan
    $totalAwalHarga = collect($items)->sum(function ($row) {
        // Ambil objek produk dari hasil preload (mendukung key huruf kecil maupun kapital dari Go)
        $produk = $row['produk'] ?? ($row['Produk'] ?? []);
        // Ambil harga dari produk, fallback ke $row['harga'], lalu 0; diubah ke integer agar aman dikali
        $harga = (int) ($produk['harga'] ?? ($row['harga'] ?? 0));
        // Ambil kuantitas item (mendukung 'jumlah' atau 'Jumlah'), minimal 1
        $qty = max(1, (int) ($row['jumlah'] ?? ($row['Jumlah'] ?? 1)));
        // Kembalikan subtotal satu item untuk dijumlahkan oleh sum()
        return $harga * $qty;
    }); // Tutup perhitungan $totalAwalHarga
        @endphp {{-- Menutup blok PHP --}}

        {{-- Kontainer utama halaman keranjang: lebar maks 7xl, tengah, padding responsif, jarak antar bagian 1rem --}}
        <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 space-y-4 flex-1">

            {{-- Tampilkan banner, daftar item, dan ringkasan hanya jika keranjang punya minimal 1 item --}}
            @if (count($items) > 0)
                {{-- Banner info gratis ongkir (muncul dengan efek animasi .reveal dari layout) --}}
                <div
                    class="reveal bg-emerald-50 border border-emerald-200/80 rounded-lg px-4 py-2.5 flex items-center gap-2.5 text-xs sm:text-sm text-emerald-800">
                    {{-- Ikon truk pengiriman berwarna hijau emerald, shrink-0 agar tidak gepeng di layar kecil --}}
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        {{-- Garis vektor (path) bentuk ikon truk pengiriman --}}
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125" />
                    </svg> {{-- Tutup ikon SVG --}}
                    {{-- Teks informasi voucher gratis ongkir --}}
                    <span>Kamu berhak menikmati <strong>Voucher Gratis Ongkir Rp 0</strong> untuk semua item di
                        keranjang!</span>
                </div> {{-- Tutup banner gratis ongkir --}}

                {{-- Pembungkus isi keranjang: 1 kolom di HP, 12 kolom di desktop (8 kiri daftar item, 4 kanan ringkasan) --}}
                <div id="cartFilled" class="reveal grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                    {{-- Kolom kiri (8/12 di desktop) untuk header tabel dan daftar item keranjang --}}
                    <div class="lg:col-span-8 space-y-3">

                        {{-- Baris header kolom tabel, disembunyikan di HP (hidden) dan tampil sebagai grid 12 kolom mulai sm --}}
                        <div
                            class="hidden sm:grid grid-cols-12 items-center bg-white rounded-lg border border-slate-200/70 px-5 py-3 text-xs font-medium text-slate-500 shadow-xs">
                            {{-- Kolom 1 (6/12): checkbox "Pilih Semua" dan label Produk --}}
                            <div class="col-span-6 flex items-center gap-3">
                                {{-- Checkbox master untuk mencentang/melepas semua item sekaligus via JS --}}
                                <input id="selectAll" type="checkbox" checked
                                    class="w-4 h-4 accent-shopee rounded cursor-pointer">
                                {{-- Label kolom Produk --}}
                                <span>Produk</span>
                            </div> {{-- Tutup kolom header Produk --}}
                            {{-- Kolom 2 (2/12): judul Harga Satuan rata tengah --}}
                            <div class="col-span-2 text-center">Harga Satuan</div>
                            {{-- Kolom 3 (2/12): judul Kuantitas rata tengah --}}
                            <div class="col-span-2 text-center">Kuantitas</div>
                            {{-- Kolom 4 (2/12): judul Total Harga rata kanan --}}
                            <div class="col-span-2 text-right">Total Harga</div>
                        </div> {{-- Tutup header kolom desktop --}}

                        {{-- Kartu grup toko dengan garis pemisah tipis (divide-y) antar item produk --}}
                        <div
                            class="bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden divide-y divide-slate-100">
                            {{-- Header nama toko di bagian atas kartu --}}
                            <div class="px-4 sm:px-5 py-3 flex items-center gap-2.5 bg-slate-50/70">
                                {{-- Lencana Mall berwarna merah --}}
                                <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                                {{-- Nama toko --}}
                                <span class="text-xs sm:text-sm font-bold text-slate-900">PasarKita Official Store</span>
                            </div> {{-- Tutup header nama toko --}}

                            {{-- Ulangi setiap baris item keranjang; jika kosong loncat ke @empty --}}
                            @forelse ($items as $item)
                                {{-- Siapkan variabel bersih untuk satu baris item keranjang --}}
                                @php
            // Ambil data relasi produk dari hasil Preload Go (cek 'produk' lalu 'Produk')
            $produk = $item['produk'] ?? ($item['Produk'] ?? []);
            // Ambil ID produk dari relasi produk, fallback ke produk_id di tabel keranjangs
            $produkId = $produk['id'] ?? ($produk['ID'] ?? ($item['produk_id'] ?? null));
            // Ambil ID baris keranjang untuk disimpan di atribut data-id
            $cartId = $item['id'] ?? ($item['ID'] ?? '');
            // Ambil harga satuan produk (integer)
            $harga = (int) ($produk['harga'] ?? ($item['harga'] ?? 0));
            // Ambil jumlah beli dari kolom jumlah keranjang, minimal 1
            $qty = max(1, (int) ($item['jumlah'] ?? ($item['Jumlah'] ?? 1)));
            // Hitung subtotal awal item (harga × jumlah)
            $subtotal = $harga * $qty;
            // Ambil nama produk sesuai kolom nama_produk di DB
            $namaProduk = $produk['nama_produk'] ?? ($item['nama_produk'] ?? 'Produk');

            // Ubah kolom gambar produk jadi URL penuh menggunakan helper $urlGambar di atas
            $gambar = $urlGambar($produk['gambar'] ?? ($produk['Gambar'] ?? ''));

            // Jika gambar utama kosong tapi produk punya array variasi, pakai gambar variasi pertama sebagai cadangan
            if ($gambar === '' && !empty($produk['variasi']) && is_array($produk['variasi'])) {
                // Simpan array variasi ke variabel lokal
                $rawVariasi = $produk['variasi'];
                // Ambil elemen pertama dari array variasi (aman walau indeksnya bukan 0)
                $firstVar = reset($rawVariasi);
                // Jika variasi berbentuk array objek ambil key 'gambar', jika string langsung proses
                $gambar = is_array($firstVar)
                    ? $urlGambar($firstVar['gambar'] ?? '')
                    : $urlGambar($firstVar);
            } // Tutup fallback gambar variasi
                                @endphp {{-- Tutup blok PHP per item --}}

                                {{-- Baris satu item keranjang; data-id, data-price, dan data-qty dipakai oleh JS recalc() --}}
                                <div class="cart-item p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center"
                                    data-id="{{ $cartId }}" data-price="{{ $harga }}"
                                    data-qty="{{ $qty }}">

                                    {{-- Kolom 1 (6/12): checkbox item + thumbnail + nama produk + tombol hapus --}}
                                    <div class="sm:col-span-6 flex items-center gap-3">
                                        {{-- Checkbox per item untuk memilih barang yang ikut dihitung di Ringkasan Belanja --}}
                                        <input type="checkbox" name="keranjang_ids[]" value="{{ $cartId }}"
                                            form="checkoutForm" checked
                                            class="item-check w-4 h-4 accent-shopee rounded cursor-pointer shrink-0">
                                        {{-- Tampilkan kotak thumbnail ber-link hanya jika $produkId tersedia (hindari error Missing parameter di route) --}}
                                        @if ($produkId)
                                            {{-- Link menuju halaman detail produk berdasarkan $produkId --}}
                                            <a href="{{ route('produk.show', $produkId) }}"
                                                class="w-20 h-20 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0 flex items-center justify-center">
                                                {{-- Render tag <img> hanya jika URL gambar tidak kosong --}}
                                                @if ($gambar !== '')
                                                    {{-- Gambar produk; jika gagal dimuat (404/error), sembunyikan img dan tampilkan SVG tepat di sebelahnya --}}
                                                    <img src="{{ $gambar }}" alt="{{ $namaProduk }}"
                                                        class="w-full h-full object-cover"
                                                        onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                                                @endif {{-- Tutup pengecekan $gambar tidak kosong --}}
                                                {{-- Ikon placeholder abu-abu; disembunyikan jika $gambar ada, muncul jika kosong atau img error --}}
                                                <svg class="w-8 h-8 text-slate-400 {{ $gambar !== '' ? 'hidden' : '' }}"
                                                    fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                    {{-- Path ikon bingkai foto --}}
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                                </svg> {{-- Tutup ikon placeholder --}}
                                            </a> {{-- Tutup link thumbnail --}}
                                        @endif {{-- Tutup pengecekan $produkId untuk thumbnail --}}

                                        {{-- Pembungkus teks produk; min-w-0 penting agar line-clamp/truncate bekerja di dalam flex --}}
                                        <div class="min-w-0">
                                            {{-- Jika $produkId ada, jadikan nama produk bisa diklik ke halaman detail --}}
                                            @if ($produkId)
                                                {{-- Link nama produk maksimal 2 baris (line-clamp-2) --}}
                                                <a href="{{ route('produk.show', $produkId) }}"
                                                    class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2 hover:text-shopee transition-colors">
                                                    {{-- Cetak nama produk dengan escaping otomatis (aman dari XSS) --}}
                                                    {{ $namaProduk }}
                                                </a> {{-- Tutup link nama produk --}}
                                            @else
                                                {{-- Fallback teks biasa jika ID produk tidak ada --}}
                                                <span class="text-xs sm:text-sm font-medium text-slate-900 line-clamp-2">
                                                    {{-- Cetak nama produk --}}
                                                    {{ $namaProduk }}
                                                </span> {{-- Tutup teks nama produk --}}
                                            @endif {{-- Tutup pengecekan $produkId untuk nama produk --}}

                                            {{-- Tampilkan lencana varian jika variabel $varian nanti diaktifkan dan ada isinya --}}
                                            @if (!empty($varian))
                                                {{-- Badge label varian --}}
                                                <span
                                                    class="inline-block mt-1 text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                                    {{-- Cetak nama varian --}}
                                                    Varian: {{ $varian }}
                                                </span> {{-- Tutup badge varian --}}
                                            @endif {{-- Tutup pengecekan $varian --}}

                                            {{-- Form hapus item (action masih '#' sampai route DELETE ke Go disambungkan) --}}
                                            <form action="{{ route('keranjang.destroy') }}" method="post" class="mt-1.5">
                                                {{-- Token keamanan CSRF wajib Laravel untuk request POST/DELETE --}}
                                                @csrf
                                                {{-- Spoofing method HTTP menjadi DELETE --}}
                                                @method('DELETE')
                                                <input type="number" name="produk_id" value="{{ $produkId }}" hidden>
                                                {{-- Tombol hapus; type="button" agar sementara ditangani JS tanpa reload halaman --}}
                                                <button type="submit"
                                                    class=" text-xs text-slate-400 hover:text-red-600 transition-colors">
                                                    {{-- Teks tombol hapus --}}
                                                    Hapus
                                                </button> {{-- Tutup tombol hapus --}}
                                            </form> {{-- Tutup form hapus --}}
                                        </div> {{-- Tutup pembungkus teks produk --}}
                                    </div> {{-- Tutup kolom 1 --}}

                                    {{-- Kolom 2 (2/12): harga satuan hanya tampil di layar sm ke atas; tabular-nums biar angka sejajar --}}
                                    <div class="hidden sm:block sm:col-span-2 text-center text-xs text-slate-600 tabular-nums">
                                        {{-- Format angka jadi Rupiah pakai pemisah titik ribuan --}}
                                        Rp {{ number_format($harga, 0, ',', '.') }}
                                    </div> {{-- Tutup kolom harga satuan --}}

                                    {{-- Kolom 3 (2/12): kontrol tambah/kurang kuantitas + subtotal khusus tampilan HP --}}
                                    <div class="inline-flex items-center border border-slate-300 rounded overflow-hidden">
                                        <button type="button"
                                            class="btn-minus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-medium">−</button>

                                        <span
                                            class="item-qty w-10 text-center text-sm font-semibold text-slate-900 tabular-nums">{{ $qty }}</span>

                                        {{-- Input hidden supaya qty ikut terkirim ke form checkout --}}
                                        <input type="hidden" name="qty[{{ $cartId }}]" value="{{ $qty }}"
                                            form="checkoutForm" class="item-qty-input">

                                        <button type="button"
                                            class="btn-plus w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-medium">+</button>
                                    </div>
                                    {{-- Kolom 4 (2/12): subtotal khusus layar sm ke atas; ikut diperbarui JS lewat .item-subtotal --}}
                                    <div
                                        class="hidden sm:block sm:col-span-2 text-right item-subtotal text-sm font-bold text-shopee tabular-nums">
                                        {{-- Cetak subtotal awal berformat Rupiah --}}
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </div> {{-- Tutup kolom subtotal desktop --}}
                                </div> {{-- Tutup satu baris .cart-item --}}
                                {{-- Cabang cadangan @forelse jika $items kosong --}}
                            @empty
                                {{-- Pesan cadangan sederhana --}}
                                <div class="p-8 text-center text-sm text-slate-500">
                                    Tidak ada item di keranjang.
                                </div> {{-- Tutup pesan kosong cadangan --}}
                            @endforelse {{-- Tutup perulangan @forelse --}}
                        </div> {{-- Tutup kartu grup toko --}}
                    </div> {{-- Tutup kolom kiri --}}

                    {{-- Kolom kanan (4/12): panel Ringkasan Belanja yang ikut menempel saat scroll di desktop (lg:sticky) --}}
                    <aside
                        class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-4">
                        {{-- Judul panel ringkasan --}}
                        <h2 class="text-base font-bold text-slate-900">Ringkasan Belanja</h2>

                        {{-- Daftar rincian biaya dengan garis bawah pembatas --}}
                        <div class="space-y-2.5 text-sm pb-4 border-b border-slate-100">
                            {{-- Baris total harga barang yang dicentang --}}
                            <div class="flex justify-between text-slate-500">
                                {{-- Label dinamis jumlah barang tercentang (diperbarui JS via #summaryLabel) --}}
                                <span id="summaryLabel">Total Harga ({{ $totalAwalQty }} barang)</span>
                                {{-- Nilai subtotal seluruh barang tercentang (diperbarui JS via #summarySubtotal) --}}
                                <span id="summarySubtotal" class="text-slate-900 font-medium tabular-nums">
                                    {{-- Cetak total harga awal --}}
                                    Rp {{ number_format($totalAwalHarga, 0, ',', '.') }}
                                </span> {{-- Tutup nilai subtotal --}}
                            </div> {{-- Tutup baris total harga --}}
                            {{-- Baris ongkos kirim --}}
                            <div class="flex justify-between text-slate-500">
                                {{-- Label ongkir --}}
                                <span>Ongkos Kirim</span>
                                {{-- Nilai ongkir (statis Gratis) --}}
                                <span class="text-emerald-600 font-semibold">Gratis</span>
                            </div> {{-- Tutup baris ongkir --}}
                            {{-- Baris diskon voucher --}}
                            <div class="flex justify-between text-slate-500">
                                {{-- Label diskon --}}
                                <span>Diskon Voucher</span>
                                {{-- Nilai diskon (statis -Rp 0) --}}
                                <span class="text-shopee font-medium tabular-nums">-Rp 0</span>
                            </div> {{-- Tutup baris diskon --}}
                        </div> {{-- Tutup daftar rincian biaya --}}

                        {{-- Baris total akhir yang harus dibayar --}}
                        <div class="flex items-baseline justify-between">
                            {{-- Label total tagihan --}}
                            <span class="text-sm font-semibold text-slate-700">Total Tagihan</span>
                            {{-- Angka total tagihan besar berwarna oranye Shopee (diperbarui JS via #summaryTotal) --}}
                            <span id="summaryTotal" class="text-xl font-extrabold tracking-tight text-shopee tabular-nums">
                                {{-- Cetak total tagihan awal --}}
                                Rp {{ number_format($totalAwalHarga, 0, ',', '.') }}
                            </span> {{-- Tutup angka total tagihan --}}
                        </div> {{-- Tutup baris total tagihan --}}

                        {{-- Tombol utama checkout (href masih '#' sampai route checkout siap) --}}
                        <form id="checkoutForm" action="{{ route('pesanan.show') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold flex items-center justify-center shadow-sm transition active:scale-[0.98]">
                                Checkout Sekarang
                            </button>
                        </form>
                        {{-- Tautan sekunder kembali ke halaman beranda / katalog --}}
                        <a href="{{ route('home') }}"
                            class="block text-center text-xs font-medium text-slate-500 hover:text-shopee transition">
                            Lanjut Belanja Produk Lain
                        </a> {{-- Tutup tautan lanjut belanja --}}
                    </aside> {{-- Tutup kolom kanan ringkasan --}}
                </div> {{-- Tutup kontainer #cartFilled --}}
            @endif {{-- Tutup blok @if (count($items) > 0) --}}

            {{-- Empty state saat keranjang kosong dari awal, atau saat semua item dihapus via JS --}}
            <div id="cartEmpty"
                class="{{ count($items) > 0 ? 'hidden' : '' }} bg-white rounded-xl border border-slate-200/70 shadow-xs px-6 py-16 text-center max-w-xl mx-auto">
                {{-- Lingkaran ikon keranjang lembut di tengah --}}
                <div class="w-20 h-20 rounded-full bg-shopee-soft text-shopee mx-auto flex items-center justify-center mb-4">
                    {{-- Ikon keranjang belanja --}}
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        {{-- Path vektor ikon keranjang --}}
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg> {{-- Tutup ikon keranjang --}}
                </div> {{-- Tutup lingkaran ikon --}}
                {{-- Judul empty state --}}
                <h2 class="text-lg font-bold text-slate-900">Keranjang Belanjamu Kosong</h2>
                {{-- Subteks ajakan belanja --}}
                <p class="text-sm text-slate-500 mt-1.5 max-w-sm mx-auto">
                    Yuk temukan produk impianmu dengan promo gratis ongkir dan diskon spesial hari ini!
                </p> {{-- Tutup subteks --}}
                {{-- Tombol CTA untuk kembali ke halaman utama --}}
                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center mt-6 h-11 px-7 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-95">
                    Belanja Sekarang
                </a> {{-- Tutup tombol CTA --}}
            </div> {{-- Tutup empty state #cartEmpty --}}
        </main> {{-- Tutup <main> --}}

        {{-- Script interaktif lokal untuk hitung ulang subtotal/total, checkbox, dan hapus item di browser --}}
        <script>
            // Jalankan script setelah seluruh elemen HTML selesai dimuat
            document.addEventListener('DOMContentLoaded', () => {
                // Memunculkan elemen ber-class .reveal secara bergantian dengan jeda 60ms per elemen
                document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'),
                    i * 60));

                // Fungsi bantu mengubah angka biasa (mis. 50000) menjadi string 'Rp 50.000'
                const formatRupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
                // Ambil referensi elemen wadah keranjang berisi
                const filledEl = document.getElementById('cartFilled');
                // Ambil referensi elemen empty state keranjang kosong
                const emptyEl = document.getElementById('cartEmpty');
                // Ambil referensi checkbox master "Pilih Semua"
                const selectAll = document.getElementById('selectAll');
                // Ambil referensi badge jumlah di navigasi jika nanti ditambahkan id="navBadge"
                const navBadge = document.getElementById('navBadge');

                // Fungsi inti untuk menghitung ulang subtotal tiap baris, badge, dan total tagihan
                function recalc() {
                    // Jika #cartFilled tidak dirender (keranjang memang kosong dari server), hentikan fungsi agar tidak error null
                    if (!filledEl || !emptyEl) return;

                    // Ambil semua baris .cart-item yang masih ada di DOM dan ubah ke array JS
                    const items = Array.from(document.querySelectorAll('.cart-item'));
                    // Jika seluruh item sudah dihapus di layar
                    if (items.length === 0) {
                        // Sembunyikan bagian isi keranjang
                        filledEl.classList.add('hidden');
                        // Tampilkan tampilan keranjang kosong
                        emptyEl.classList.remove('hidden');
                        // Jika badge navigasi ada, ubah angkanya jadi '0'
                        if (navBadge) navBadge.textContent = '0';
                        // Hentikan eksekusi fungsi di sini
                        return;
                    } // Tutup kondisi keranjang kosong

                    // Inisialisasi total barang yang dicentang
                    let totalQty = 0;
                    // Inisialisasi total harga barang yang dicentang
                    let totalPrice = 0;
                    // Inisialisasi total seluruh kuantitas untuk badge keranjang
                    let badgeTotal = 0;

                    // Loop setiap baris item keranjang
                    items.forEach(item => {
                        // Baca harga satuan dari atribut data-price (ubah ke angka, default 0)
                        const price = Number(item.dataset.price || 0);
                        // Baca jumlah dari atribut data-qty (minimal 1)
                        const qty = Math.max(1, Number(item.dataset.qty || 1));
                        // Hitung subtotal baris ini
                        const sub = price * qty;
                        // Tambahkan kuantitas item ke total badge (termasuk yang tidak dicentang)
                        badgeTotal += qty;

                        // Cari elemen teks angka kuantitas di dalam baris ini
                        const qtyEl = item.querySelector('.item-qty');
                        // Jika elemennya ditemukan, perbarui angkanya
                        if (qtyEl) qtyEl.textContent = qty;

                        // Cari input hidden kuantitas di dalam baris ini
                        const qtyInput = item.querySelector('.item-qty-input');
                        // Perbarui nilainya supaya ikut terkirim saat Checkout Sekarang diklik
                        if (qtyInput) qtyInput.value = qty;

                        // Perbarui semua elemen subtotal di baris ini (versi HP dan versi desktop sekaligus)
                        item.querySelectorAll('.item-subtotal').forEach(el => {
                            // Set teks jadi format Rupiah baru
                            el.textContent = formatRupiah(sub);
                        }); // Tutup update subtotal baris

                        // Cari checkbox di dalam baris ini
                        const check = item.querySelector('.item-check');
                        // Hanya hitung ke Ringkasan Belanja jika checkbox ada dan sedang dicentang
                        if (check && check.checked) {
                            // Tambahkan qty baris ini ke total barang tercentang
                            totalQty += qty;
                            // Tambahkan subtotal baris ini ke total tagihan
                            totalPrice += sub;
                        } // Tutup pengecekan checkbox
                    }); // Tutup loop items.forEach

                    // Jika elemen badge navigasi ada, tampilkan total kuantitas terbaru
                    if (navBadge) navBadge.textContent = badgeTotal;

                    // Ambil elemen label total harga di panel ringkasan
                    const summaryLabel = document.getElementById('summaryLabel');
                    // Ambil elemen angka subtotal di panel ringkasan
                    const summarySubtotal = document.getElementById('summarySubtotal');
                    // Ambil elemen angka total tagihan akhir di panel ringkasan
                    const summaryTotal = document.getElementById('summaryTotal');

                    // Perbarui teks label menjadi jumlah barang tercentang terbaru
                    if (summaryLabel) summaryLabel.textContent = `Total Harga (${totalQty} barang)`;
                    // Perbarui angka subtotal di ringkasan
                    if (summarySubtotal) summarySubtotal.textContent = formatRupiah(totalPrice);
                    // Perbarui angka total tagihan akhir di ringkasan
                    if (summaryTotal) summaryTotal.textContent = formatRupiah(totalPrice);
                } // Tutup fungsi recalc()

                // Pasang event listener untuk setiap baris produk di keranjang
                document.querySelectorAll('.cart-item').forEach(item => {
                    // Ambil tombol tambah (+) di baris ini
                    const btnPlus = item.querySelector('.btn-plus');
                    // Ambil tombol kurang (−) di baris ini
                    const btnMinus = item.querySelector('.btn-minus');
                    // Ambil tombol hapus di baris ini
                    const btnHapus = item.querySelector('.btn-hapus');
                    // Ambil checkbox di baris ini
                    const check = item.querySelector('.item-check');

                    // Saat tombol + diklik (pakai ?. agar aman jika elemen null)
                    btnPlus?.addEventListener('click', () => {
                        // Tambah 1 ke data-qty baris ini
                        item.dataset.qty = Number(item.dataset.qty || 1) + 1;
                        // Hitung ulang tampilan harga dan ringkasan
                        recalc();
                    }); // Tutup listener tombol +

                    // Saat tombol − diklik
                    btnMinus?.addEventListener('click', () => {
                        // Kurangi 1 dari data-qty saat ini
                        const next = Number(item.dataset.qty || 1) - 1;
                        // Jika hasilnya 0 atau kurang, hapus baris item dari tampilan DOM
                        if (next <= 0) {
                            // Hapus elemen HTML item ini
                            item.remove();
                        } else {
                            // Kalau masih >= 1, simpan nilai qty baru ke data-qty
                            item.dataset.qty = next;
                        } // Tutup pengecekan nilai next
                        // Hitung ulang tampilan harga dan ringkasan
                        recalc();
                    }); // Tutup listener tombol 
                }); // Tutup pemasangan listener per .cart-item

                // Saat checkbox master "Pilih Semua" berubah status
                selectAll?.addEventListener('change', () => {
                    // Samakan status centang semua .item-check dengan status #selectAll
                    document.querySelectorAll('.item-check').forEach(c => c.checked = selectAll.checked);
                    // Hitung ulang ringkasan berdasarkan pilihan baru
                    recalc();
                }); // Tutup listener #selectAll

                // Panggil recalc() sekali saat halaman baru dibuka agar angka selalu sinkron
                recalc();
            }); // Tutup listener DOMContentLoaded
        </script> {{-- Tutup blok script --}}
@endsection {{-- Tutup @section('content') --}}
