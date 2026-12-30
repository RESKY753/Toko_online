@extends('layouts.app')

@section('content')
    <main class="max-w-4xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 space-y-5 flex-1">

        <!-- Header + Tombol Kembali -->
        <div class="flex items-center justify-between gap-3">
            <div>
                <a href="{{ route('indexSeller') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-shopee transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Tambah Produk Baru</h1>
            </div>
        </div>

        <!-- Card Form Tambah Produk -->
        <form action="{{ route('produkStore') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200/70 shadow-xs p-5 sm:p-6 space-y-6">
            @csrf

            <!-- Informasi Dasar -->
            <div class="space-y-4">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 pb-2 border-b border-slate-100">
                    Informasi Produk
                </h2>

                <!-- Upload Foto Produk + Preview -->
                <div>
                    <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">Foto Produk</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <label
                            class="w-28 h-28 rounded-xl border-2 border-dashed {{ $errors->has('gambar') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} hover:border-shopee hover:bg-shopee-soft/40 flex flex-col items-center justify-center text-center cursor-pointer transition shrink-0 overflow-hidden relative">
                            <!-- Preview gambar -->
                            <img id="previewGambar" src="" alt="Preview" class="hidden w-full h-full object-cover">

                            <!-- Placeholder awal -->
                            <div id="placeholderGambar" class="flex flex-col items-center justify-center">
                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span class="text-[11px] font-semibold text-slate-500 mt-1">Upload Foto</span>
                            </div>

                            <input id="inputGambar" type="file" name="gambar" accept="image/*" class="hidden">
                        </label>
                        <div class="text-xs text-slate-500 space-y-1">
                            <p class="font-medium text-slate-700">Gunakan foto persegi (1:1) agar tampil rapi di katalog.
                            </p>
                            <p>Format: JPG, PNG, atau WEBP. Maksimal 2MB.</p>
                        </div>
                    </div>
                    @error('gambar')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Produk -->
                <div>
                    <label for="nama_produk" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input id="nama_produk" type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                        placeholder="Contoh: Headphone Bluetooth ANC Wireless"
                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border {{ $errors->has('nama_produk') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2">
                    @error('nama_produk')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="kategori" name="kategori" required
                        class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border {{ $errors->has('kategori') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2">
                        <option value="">Pilih kategori...</option>
                        <option value="audio" {{ old('kategori') === 'audio' ? 'selected' : '' }}>Audio</option>
                        <option value="aksesoris" {{ old('kategori') === 'aksesoris' ? 'selected' : '' }}>Jam & Aksesoris
                        </option>
                        <option value="tas" {{ old('kategori') === 'tas' ? 'selected' : '' }}>Tas & Dompet</option>
                        <option value="rumah" {{ old('kategori') === 'rumah' ? 'selected' : '' }}>Rumah Tangga</option>
                        <option value="footwear" {{ old('kategori') === 'footwear' ? 'selected' : '' }}>Sepatu</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Deskripsi Produk
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        placeholder="Tuliskan spesifikasi, bahan, ukuran, atau keunggulan produk..."
                        class="w-full p-3.5 rounded-lg bg-slate-50 border {{ $errors->has('deskripsi') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 resize-y">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Harga & Stok -->
            <div class="space-y-4">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 pb-2 border-b border-slate-100">
                    Harga & Stok
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Harga -->
                    <div>
                        <label for="harga" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                            Harga Satuan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">Rp</span>
                            <input id="harga" type="number" name="harga" min="0" value="{{ old('harga') }}" required
                                placeholder="150000"
                                class="w-full h-11 pl-11 pr-3.5 rounded-lg bg-slate-50 border {{ $errors->has('harga') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:ring-2">
                        </div>
                        @error('harga')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                            Stok Tersedia <span class="text-red-500">*</span>
                        </label>
                        <input id="stok" type="number" name="stok" min="0" value="{{ old('stok') }}" required
                            placeholder="10"
                            class="w-full h-11 px-3.5 rounded-lg bg-slate-50 border {{ $errors->has('stok') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-shopee focus:ring-shopee/15' }} text-sm text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:ring-2">
                        @error('stok')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div
                class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-4 border-t border-slate-100">
                <a href="{{ route('indexSeller') }}"
                    class="h-11 px-6 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold flex items-center justify-center transition">
                    Batal
                </a>
                <button type="submit"
                    class="h-11 px-7 rounded-lg bg-shopee hover:bg-shopee-dark text-white text-sm font-bold shadow-sm transition active:scale-[0.98]">
                    Simpan Produk
                </button>
            </div>
        </form>

    </main>

    <script>
        const inputGambar = document.getElementById('inputGambar');
        const previewGambar = document.getElementById('previewGambar');
        const placeholderGambar = document.getElementById('placeholderGambar');

        inputGambar?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            previewGambar.src = URL.createObjectURL(file);
            previewGambar.classList.remove('hidden');
            placeholderGambar.classList.add('hidden');
        });
    </script>
@endsection