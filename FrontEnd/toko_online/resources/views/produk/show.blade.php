 @extends('layouts.app')
 @section('content')
     <main class="max-w-6xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-4 flex-1">

         {{-- Breadcrumb --}}
         <nav class="flex items-center gap-1.5 text-xs text-slate-500 overflow-x-auto whitespace-nowrap">
             <a href="{{ url('/') }}" class="text-sky-700 hover:underline">PasarKita</a>
             <span>›</span>
             <a href="../home.blade.php" class="text-sky-700 hover:underline">{{ ucfirst($produk['kategori']) }}</a>
             <span>›</span>
             <span class="text-slate-600 truncate">{{ ucfirst($produk['nama_produk']) }}</span>
         </nav>

         {{-- Kartu Utama 2 Kolom --}}
         <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-6">
             <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                 @php
                     // Helper untuk mengubah path "/uploads/..." jadi URL lengkap server Go
                     $urlGambar = function ($path) {
                         if (empty($path) || !is_string($path)) {
                             return '';
                         }
                         return str_starts_with($path, 'http') ? $path : 'http://localhost:8080/' . ltrim($path, '/');
                     };

                     // Ambil gambar utama produk
                     $gambarUtama = $urlGambar($produk['gambar'] ?? '');

                     // Ambil data variasi kalau ada, lalu buang item yang path gambarnya kosong
                     $rawVariasi = is_array($produk['variasi'] ?? null) ? $produk['variasi'] : [];
                     $variasiList = [];

                     foreach ($rawVariasi as $item) {
                         // Mendukung format array object ['gambar' => '...', 'label' => '...'] maupun string path langsung
                         $src = is_array($item) ? $urlGambar($item['gambar'] ?? '') : $urlGambar($item);
                         $label = is_array($item) ? $item['label'] ?? ($item['nama'] ?? 'Variasi') : 'Variasi';

                         if ($src !== '') {
                             $variasiList[] = [
                                 'src' => $src,
                                 'label' => $label,
                             ];
                         }
                     }

                     // Kalau gambar utama kosong tapi ada variasi, pakai variasi pertama sebagai tampilan awal
                     if ($gambarUtama === '' && count($variasiList) > 0) {
                         $gambarUtama = $variasiList[0]['src'];
                     }
                 @endphp

                 {{-- Kolom Kiri: Galeri Gambar Rasio 1:1 --}}
                 <div class="lg:col-span-5 space-y-3">
                     <div id="mainPreview"
                         class="relative aspect-square rounded-lg overflow-hidden bg-slate-100 border border-slate-200/70 flex items-center justify-center">

                         {{-- Gambar utama: src hanya diisi kalau path tidak kosong; kalau gagal load (404/error), otomatis sembunyi --}}
                         <img id="mainImg" @if ($gambarUtama !== '') src="{{ $gambarUtama }}" @endif
                             alt="{{ $produk['nama_produk'] ?? 'Foto Produk' }}"
                             class="w-full h-full object-cover {{ $gambarUtama === '' ? 'hidden' : '' }}"
                             onerror="this.classList.add('hidden'); document.getElementById('mainPlaceholder').classList.remove('hidden');">

                         {{-- Fallback saat gambar utama kosong atau error --}}
                         <div id="mainPlaceholder"
                             class="w-full h-full flex items-center justify-center text-slate-400 text-sm font-medium {{ $gambarUtama !== '' ? 'hidden' : '' }}">
                             Tidak ada foto
                         </div>

                         <span
                             class="absolute top-3 left-3 bg-shopee text-white text-[11px] font-bold px-2 py-0.5 rounded shadow-xs">Star+</span>
                     </div>

                     {{-- Deret tombol variasi: hanya tampil kalau ada minimal 1 gambar variasi --}}
                     @if (count($variasiList) > 0)
                         <div id="thumbList" class="grid grid-cols-4 gap-2">
                             @foreach ($variasiList as $var)
                                 <button type="button" data-img="{{ $var['src'] }}" data-label="{{ $var['label'] }}"
                                     title="{{ $var['label'] }}"
                                     class="thumb-btn aspect-square rounded-md overflow-hidden bg-slate-100 transition {{ $var['src'] === $gambarUtama ? 'border-2 border-shopee' : 'border border-slate-200 hover:border-shopee' }}">
                                     <img src="{{ $var['src'] }}" alt="{{ $var['label'] }}"
                                         class="w-full h-full object-cover" {{-- Kalau foto
                                                    variasi error/404, hapus tombol ini; kalau semua tombol habis, hapus sekalian wadahnya --}}
                                         onerror="const btn = this.closest('.thumb-btn'); const wrap = document.getElementById('thumbList'); if (btn) btn.remove(); if (wrap && wrap.children.length === 0) wrap.remove();">
                                 </button>
                             @endforeach
                         </div>
                     @endif
                 </div>

                 {{-- Kolom Kanan: Info Produk & CTA --}}
                 <div class="lg:col-span-7 flex flex-col gap-5">
                     <div>
                         <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug tracking-tight">
                             {{ $produk['nama_produk'] }}
                         </h1>
                         <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-500">
                             <span
                                 class="inline-flex items-center gap-1 font-semibold text-shopee underline underline-offset-4">4.9
                                 ★★★★★</span>
                             <span class="w-px h-3 bg-slate-200"></span>
                             <span><strong class="text-slate-800">248</strong> Penilaian</span>
                             <span class="w-px h-3 bg-slate-200"></span>
                             <span><strong class="text-slate-800">1,2RB</strong> Terjual</span>
                         </div>
                     </div>

                     {{-- Blok Harga Khas Shopee --}}
                     <div class="bg-[#FAFAFA] rounded-lg px-4 sm:px-5 py-4 flex flex-wrap items-center gap-3">
                         {{-- <span class="text-sm text-slate-400 line-through tabular-nums">Rp 750.000</span> --}}
                         <span class="text-2xl sm:text-3xl font-extrabold text-shopee tracking-tight tabular-nums">
                             {{ number_format($produk['harga'], 0, ',', '.') }}
                         </span>
                         {{-- <span class="bg-shopee text-white text-[10px] font-bold uppercase px-1.5 py-0.5 rounded">35%
                                             OFF</span> --}}
                     </div>

                     {{-- Info Pengiriman --}}
                     <div class="grid grid-cols-1 sm:grid-cols-12 gap-y-2 text-xs sm:text-sm">
                         <span class="sm:col-span-3 text-slate-500">Pengiriman</span>
                         <div class="sm:col-span-9 space-y-1">
                             <p class="font-medium text-emerald-600 flex items-center gap-1.5">
                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round"
                                         d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25" />
                                 </svg>
                                 Gratis Ongkir • Estimasi tiba 2–4 hari
                             </p>
                             <p class="text-xs text-slate-500">Dikirim dari Kota Bandung, Jawa Barat</p>
                         </div>
                     </div>

                     @if (count($variasiList) > 0)
                         {{-- Pilih Varian Warna --}}
                         <div class="grid grid-cols-1 sm:grid-cols-12 gap-y-2 items-center text-xs sm:text-sm">
                             <span class="sm:col-span-3 text-slate-500">Warna</span>
                             <div class="sm:col-span-9 flex flex-wrap gap-2">
                                 <button type="button" data-label="Matte Black"
                                     class="variant-btn px-3.5 py-1.5 rounded border border-shopee bg-shopee-soft text-shopee font-semibold text-xs transition">Matte
                                     Black</button>
                                 <button type="button" data-label="Ocean Blue"
                                     class="variant-btn px-3.5 py-1.5 rounded border border-slate-200 hover:border-shopee text-slate-700 text-xs transition">Ocean
                                     Blue</button>
                                 <button type="button" data-label="Warm Sand"
                                     class="variant-btn px-3.5 py-1.5 rounded border border-slate-200 hover:border-shopee text-slate-700 text-xs transition">Warm
                                     Sand</button>
                                 <button type="button" data-label="Sage Green"
                                     class="variant-btn px-3.5 py-1.5 rounded border border-slate-200 hover:border-shopee text-slate-700 text-xs transition">Sage
                                     Green</button>
                             </div>
                         </div>
                     @endif

                     {{-- Form Tambah ke Keranjang (Sesuai Golang Endpoint: user_id, produk_id, jumlah) --}}
                     {{-- Laravel: <form action="{{ route('keranjang.store') }}" method="POST"> --}}
                     <form id="addCartForm" action="{{ route('keranjang.store') }}" method="POST" class="space-y-5 pt-1">
                         @csrf
                         {{-- Ganti value="1" jadi ID produk asli --}}
                         <input type="hidden" name="produk_id" value="{{ $produk['id'] }}">

                         <div class="grid grid-cols-1 sm:grid-cols-12 gap-y-2 items-center text-xs sm:text-sm">
                             <span class="sm:col-span-3 text-slate-500">Kuantitas</span>
                             <div class="sm:col-span-9 flex items-center gap-3">
                                 <div class="inline-flex items-center border border-slate-300 rounded overflow-hidden">
                                     <button type="button" id="qtyMinus"
                                         class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-lg font-medium disabled:opacity-40 disabled:cursor-not-allowed">−</button>
                                     <input id="qtyInput" type="number" name="jumlah"
                                         value="{{ ($produk['stok'] ?? 0) > 0 ? 1 : 0 }}"
                                         min="{{ ($produk['stok'] ?? 0) > 0 ? 1 : 0 }}" max="{{ $produk['stok'] ?? 0 }}"
                                         class="w-14 h-9 text-center text-sm font-semibold text-slate-900 border-x border-slate-300 focus:outline-none tabular-nums">
                                     <button type="button" id="qtyPlus"
                                         class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-lg font-medium disabled:opacity-40 disabled:cursor-not-allowed">+</button>
                                 </div>
                                 <span class="text-xs text-slate-500">Tersisa <strong
                                         class="text-slate-700 tabular-nums">{{ $produk['stok'] ?? 0 }}</strong>
                                     buah</span>
                             </div>
                         </div>

                         {{-- Dual CTA ala Shopee --}}
                         <div class="flex flex-col sm:flex-row gap-3 pt-2">
                             <button type="submit"
                                 class="flex-1 h-12 rounded-md border border-shopee bg-shopee-soft hover:bg-orange-100 text-shopee font-semibold text-sm flex items-center justify-center gap-2 transition active:scale-[0.98]">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round"
                                         d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" />
                                 </svg>
                                 Masukkan Keranjang
                             </button>
                             <button type="submit" formaction="{{ route('pesanan.show') }}" formmethod="GET"
                                 class="flex-1 h-12 rounded-md bg-shopee hover:bg-shopee-dark text-white font-semibold text-sm flex items-center justify-center shadow-sm transition active:scale-[0.98]">
                                 Beli Sekarang
                             </button>
                         </div>
                     </form>
                 </div>
             </div>
         </section>

         {{-- Strip Info Toko --}}
         <section
             class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
             <div class="flex items-center gap-3.5">
                 <span
                     class="w-12 h-12 rounded-full bg-gradient-to-br from-[#EE4D2D] to-[#FF8042] text-white font-extrabold flex items-center justify-center shadow-sm">PK</span>
                 <div>
                     <div class="flex items-center gap-2">
                         <h2 class="text-sm font-bold text-slate-900">PasarKita Official Store</h2>
                         <span class="text-[10px] font-bold bg-red-700 text-white px-1.5 py-0.5 rounded">Mall</span>
                     </div>
                     <p class="text-xs text-emerald-600 font-medium mt-0.5">● Aktif 5 menit lalu</p>
                 </div>
             </div>
             <div class="grid grid-cols-3 gap-6 text-center text-xs sm:border-l sm:border-slate-200 sm:pl-6">
                 <div>
                     <p class="text-slate-500">Penilaian</p>
                     <p class="font-bold text-shopee mt-0.5">4.9</p>
                 </div>
                 <div>
                     <p class="text-slate-500">Produk</p>
                     <p class="font-bold text-slate-800 mt-0.5">128</p>
                 </div>
                 <div>
                     <p class="text-slate-500">Dibalas</p>
                     <p class="font-bold text-slate-800 mt-0.5">98%</p>
                 </div>
             </div>
         </section>

         {{-- Spesifikasi & Deskripsi Produk --}}
         <section class="reveal bg-white rounded-xl border border-slate-200/70 shadow-xs p-4 sm:p-6 space-y-5">
             <div class="bg-[#FAFAFA] px-4 py-2.5 rounded text-sm font-bold uppercase tracking-wide text-slate-800">
                 Spesifikasi & Deskripsi Produk
             </div>
             <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs sm:text-sm pb-4 border-b border-slate-100">
                 <div>
                     <p class="text-slate-500">Konektivitas</p>
                     <p class="font-medium text-slate-800 mt-0.5">Bluetooth 5.3 & AUX</p>
                 </div>
                 <div>
                     <p class="text-slate-500">Daya Tahan Baterai</p>
                     <p class="font-medium text-slate-800 mt-0.5">Hingga 40 Jam</p>
                 </div>
                 <div>
                     <p class="text-slate-500">Stok Gudang</p>
                     <p class="font-medium text-slate-800 mt-0.5">{{ $produk['stok'] }} unit</p>
                 </div>
                 <div>
                     <p class="text-slate-500">Garansi</p>
                     <p class="font-medium text-slate-800 mt-0.5">Resmi 12 Bulan</p>
                 </div>
             </div>
             <p class="text-sm text-slate-600 leading-relaxed">
                 {{ $produk['deskripsi'] }}
             </p>
         </section>
     </main>
     <script>
         // Jalankan kode setelah seluruh elemen HTML selesai dimuat oleh browser
         document.addEventListener('DOMContentLoaded', () => {
             // Ambil elemen input angka kuantitas berdasarkan id="qtyInput"
             const qtyInput = document.getElementById('qtyInput');
             // Ambil tombol kurang (−) berdasarkan id="qtyMinus"
             const qtyMinus = document.getElementById('qtyMinus');
             // Ambil tombol tambah (+) berdasarkan id="qtyPlus"
             const qtyPlus = document.getElementById('qtyPlus');

             // Jika salah satu elemen tidak ditemukan di halaman, hentikan script agar tidak error
             if (!qtyInput || !qtyMinus || !qtyPlus) return;

             // Ambil nilai atribut max (stok produk) lalu ubah ke integer; jika kosong/bukan angka, jadikan null
             const rawMax = parseInt(qtyInput.getAttribute('max'), 10);
             // Cek apakah atribut max berupa angka valid dan lebih besar dari 0
             const hasStockLimit = !isNaN(rawMax) && rawMax > 0;
             // Batas minimal pembelian selalu 1 (supaya tidak pernah tersimpan 0)
             const min = 1;
             // Jika ada batas stok valid pakai rawMax; kalau tidak, pakai Infinity agar user tetap bisa klik +
             const max = hasStockLimit ? rawMax : Infinity;

             // Fungsi untuk memvalidasi dan memperbarui tampilan angka serta status tombol +/-
             function updateQty() {
                 // Baca nilai saat ini di dalam kotak input dan ubah ke integer
                 let val = parseInt(qtyInput.value, 10);

                 // Jika input kosong, bukan angka (NaN), atau kurang dari min (1), paksa kembali ke min (1)
                 if (isNaN(val) || val < min) val = min;

                 // Jika nilai melebihi batas stok maksimal, paksa turun ke nilai max
                 if (val > max) val = max;

                 // Tulis kembali nilai yang sudah aman ke dalam kotak input (agar ini yang terkirim ke server)
                 qtyInput.value = val;

                 // Matikan (disable) tombol kurang (−) jika jumlah sudah di angka minimal (1)
                 qtyMinus.disabled = val <= min;

                 // Matikan (disable) tombol tambah (+) jika stok terbatas dan jumlah sudah mencapai maksimal
                 qtyPlus.disabled = val >= max;
             }

             // Pasang pendengar klik pada tombol kurang (−)
             qtyMinus.addEventListener('click', () => {
                 // Ambil nilai angka sekarang (kalau kosong/error anggap 1)
                 const val = parseInt(qtyInput.value, 10) || min;
                 // Kurangi 1 dari nilai sekarang lalu simpan ke input
                 qtyInput.value = val - 1;
                 // Panggil updateQty() untuk memastikan nilai tidak turun di bawah 1 dan atur tombol disabled
                 updateQty();
             });

             // Pasang pendengar klik pada tombol tambah (+)
             qtyPlus.addEventListener('click', () => {
                 // Ambil nilai angka sekarang (kalau kosong/error anggap 1)
                 const val = parseInt(qtyInput.value, 10) || min;
                 // Tambah 1 ke nilai sekarang lalu simpan ke input
                 qtyInput.value = val + 1;
                 // Panggil updateQty() untuk memastikan nilai tidak melebihi stok dan atur tombol disabled
                 updateQty();
             });

             // Jika user mengetik angka secara manual di kotak input lalu pindah fokus, rapikan ulang nilainya
             qtyInput.addEventListener('change', updateQty);

             // Panggil updateQty() sekali saat halaman pertama kali dibuka agar nilai awal langsung 1 (bukan 0)
             updateQty();
         });
     </script>
 @endsection
