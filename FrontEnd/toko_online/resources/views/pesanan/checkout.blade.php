{{-- Mewarisi layout utama aplikasi --}}
@extends('layouts.app')

{{-- Membuka bagian konten utama --}}
@section('content')
    {{-- Blok PHP awal untuk menyiapkan nilai default dan helper URL gambar --}}
    @php
        // Pastikan $items selalu berupa array agar @foreach tidak error
        $items = $items ?? [];
        // Total harga produk dari controller, dipaksa ke integer
        $totalHarga = (int) ($totalHarga ?? 0);
        // Biaya layanan tetap Rp 1.000
        $biayaLayanan = 1000;

        // Helper untuk mengubah path gambar lokal menjadi URL penuh server Go
        $urlGambar = function ($path) {
            if (empty($path) || !is_string($path)) {
                return '';
            }
            $path = trim($path);
            if ($path === '') {
                return '';
            }
            return str_starts_with($path, 'http') ? $path : 'http://localhost:8080/' . ltrim($path, '/');
        };
    @endphp

    <style>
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
    </style>

    {{-- Menampilkan pesan error dari flash session jika proses checkout / Midtrans gagal --}}
    @if (session('error'))
        <div class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 pt-4">
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Form Checkout diarahkan ke route('pesanans.store') dengan method POST --}}
    <form id="checkoutForm" action="{{ route('pesanans.store') }}" method="POST"
        class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 flex-1">
        {{-- Token CSRF wajib untuk keamanan form POST di Laravel --}}
        @csrf

        {{-- Kirim nilai biaya layanan ke backend agar konsisten dengan tampilan --}}
        <input type="hidden" name="biaya_layanan" value="{{ $biayaLayanan }}">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Kolom Kiri (Alamat, Daftar Produk, Opsi Pengiriman, Metode Pembayaran) --}}
            <div class="lg:col-span-8 space-y-4">

                {{-- 1. Alamat Pengiriman --}}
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
                            <a href="{{ route('akun.index') }}" class="text-xs font-semibold text-sky-700 hover:underline">
                                Ubah di Akun
                            </a>
                        </div>

                        <div class="text-xs sm:text-sm space-y-1">
                            {{-- Menampilkan nama dan nomor HP user jika dikirim controller --}}
                            <p class="font-bold text-slate-900">
                                {{ $user['username'] ?? 'Penerima' }}
                                <span class="font-normal text-slate-500">{{ $user['no_hp'] ?? '' }}</span>
                            </p>
                            {{-- Textarea alamat pengiriman yang wajib diisi --}}
                            <textarea name="alamat" rows="2" required placeholder="Masukkan alamat lengkap pengiriman..."
                                class="w-full mt-2 p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 resize-none">{{ old('alamat', $user['alamat'] ?? '') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 2. Produk Dipesan (Looping dinamis dari $items menggunakan $index agar tidak saling menimpa) --}}
                <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2">
                        <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                        <h2 class="text-xs sm:text-sm font-bold text-slate-900">PasarKita Official Store</h2>
                    </div>

                    <div class="divide-y divide-slate-100 px-5">
                        {{-- Pakai $index (0, 1, 2, ...) supaya setiap produk dikirim sebagai array terpisah --}}
                        @foreach ($items as $index => $item)
                            @php
                                // Ambil data penting produk (dukung key huruf kecil maupun kapital dari API Go)
                                $cartId = $item['id'] ?? ($item['ID'] ?? '');
                                $produk = $item['produk'] ?? ($item['Produk'] ?? []);
                                $produkId = $produk['id'] ?? ($produk['ID'] ?? ($item['produk_id'] ?? ($item['ProdukId'] ?? '')));
                                $namaProduk = $produk['nama_produk'] ?? ($item['nama_produk'] ?? 'Produk');
                                $harga = (int) ($produk['harga'] ?? ($item['harga'] ?? 0));
                                $qty = max(1, (int) ($item['jumlah'] ?? ($item['Jumlah'] ?? 1)));
                                $subtotalItem = $harga * $qty;
                                $gambar = $urlGambar($produk['gambar'] ?? ($produk['Gambar'] ?? ''));
                            @endphp

                            {{-- Kirim ID keranjang dalam array agar backend bisa menghapus keranjang setelah checkout --}}
                            <input type="hidden" name="keranjang_ids[]" value="{{ $cartId }}">

                            {{-- PERBAIKAN UTAMA: gunakan items[$index][...] agar 2+ produk TIDAK saling menimpa --}}
                            <input type="hidden" name="items[{{ $index }}][produk_id]" value="{{ $produkId }}">
                            <input type="hidden" name="items[{{ $index }}][qty]" value="{{ $qty }}">

                            <div class="py-4 flex items-center gap-4">
                                {{-- Kotak thumbnail gambar produk --}}
                                <div
                                    class="w-16 h-16 rounded-lg overflow-hidden bg-[#ECEFF4] shrink-0 flex items-center justify-center">
                                    @if ($gambar !== '')
                                        <img src="{{ $gambar }}" alt="{{ $namaProduk }}"
                                            class="w-full h-full object-cover"
                                            onerror="this.classList.add('hidden'); this.nextElementSibling?.classList.remove('hidden');">
                                    @endif
                                    <svg class="w-7 h-7 text-slate-400 {{ $gambar !== '' ? 'hidden' : '' }}" fill="none"
                                        stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                    </svg>
                                </div>
                                {{-- Nama produk, harga satuan, dan jumlah beli --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs sm:text-sm font-medium text-slate-900 truncate">{{ $namaProduk }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 tabular-nums">
                                        Rp {{ number_format($harga, 0, ',', '.') }} × {{ $qty }}
                                    </p>
                                </div>
                                {{-- Subtotal untuk 1 baris produk ini --}}
                                <span class="text-sm font-bold text-slate-900 tabular-nums shrink-0">
                                    Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Opsi Pengiriman & Catatan --}}
                    <div class="bg-sky-50/40 border-t border-slate-100 p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block text-slate-600 font-medium mb-1.5">Pesan untuk Penjual</label>
                            <input type="text" name="catatan" placeholder="Opsional: tinggalkan pesan..."
                                class="w-full h-9 px-3 rounded-md bg-white border border-slate-200 focus:outline-none focus:border-shopee">
                        </div>
                        <div>
                            <label class="block text-slate-600 font-medium mb-1.5">Opsi Pengiriman</label>
                            {{-- Nilai ongkir (0 atau 15000) ikut terkirim saat form disubmit --}}
                            <select id="kurirSelect" name="ongkir"
                                class="w-full h-9 px-3 rounded-md bg-white border border-slate-200 font-medium text-slate-800 focus:outline-none focus:border-shopee">
                                <option value="0">Reguler (2–4 hari) — Gratis Ongkir</option>
                                <option value="15000">Instant Kurir (3 jam) — Rp 15.000</option>
                            </select>
                        </div>
                    </div>
                </section>

                {{-- 3. Metode Pembayaran --}}
                <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-3">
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
                        <span class="text-slate-900 tabular-nums">
                            Rp {{ number_format($totalHarga, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Total Ongkos Kirim</span>
                        <span id="ongkirVal" class="text-emerald-600 font-semibold tabular-nums">Gratis</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Biaya Layanan</span>
                        <span class="text-slate-900 tabular-nums">
                            Rp {{ number_format($biayaLayanan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Total akhir: subtotal + biaya layanan + ongkir (diperbarui live oleh JS saat ganti kurir) --}}
                <div class="flex items-baseline justify-between">
                    <span class="text-sm font-semibold text-slate-700">Total Pembayaran</span>
                    <span id="grandTotal" class="text-xl font-extrabold tracking-tight text-shopee tabular-nums">
                        Rp {{ number_format($totalHarga + $biayaLayanan, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit"
                    class="w-full h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                    Buat Pesanan
                </button>
                <p class="text-[11px] text-slate-500 text-center">
                    Dengan menekan Buat Pesanan, kamu menyetujui syarat & ketentuan PasarKita.
                </p>
            </aside>
        </div>
    </form>

    {{-- Script animasi reveal dan perhitungan live total saat opsi pengiriman berubah --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Munculkan elemen berkelas .reveal secara bertahap
            document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'), i * 60));

            const kurirSelect = document.getElementById('kurirSelect');
            const ongkirVal = document.getElementById('ongkirVal');
            const grandTotal = document.getElementById('grandTotal');
            const subtotal = {{ $totalHarga }};
            const layanan = {{ $biayaLayanan }};

            // Update tampilan ongkir dan total pembayaran saat user memilih kurir
            kurirSelect?.addEventListener('change', () => {
                const ongkir = Number(kurirSelect.value || 0);
                ongkirVal.textContent = ongkir === 0 ? 'Gratis' : 'Rp ' + ongkir.toLocaleString('id-ID');
                ongkirVal.classList.toggle('text-emerald-600', ongkir === 0);
                ongkirVal.classList.toggle('text-slate-900', ongkir > 0);
                grandTotal.textContent = 'Rp ' + (subtotal + layanan + ongkir).toLocaleString('id-ID');
            });
        });
    </script>
@endsection