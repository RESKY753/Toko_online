<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Client\ConnectionException;

class Pesanancontroller extends Controller
{
    public function show(Request $request)
    {
        // Mengambil token JWT milik user yang tersimpan di session saat login
        $token = session('token');
        // Mengecek apakah token tidak ada/kosong; kalau belum login, lempar ke halaman login
        if (!$token) {
            // Redirect ke route 'login' sambil membawa pesan error sementara
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Mengirim request HTTP GET ke endpoint /usersbyid di Go untuk mengambil data profil & alamat user
        $resuser = Http::withToken($token)->get(config('services.go_api.url') . '/usersbyid');

        // Mengambil isi key 'user' dari JSON balasan Go; kalau null, ubah menjadi array kosong []
        $user = $resuser->json('user') ?? [];

        // =========================================================================
        // KASUS 1: Datang dari tombol "Beli Sekarang" (mengirim produk_id & jumlah)
        // =========================================================================
        // Mengecek apakah request berisi input 'produk_id' yang tidak kosong
        if ($request->filled('produk_id')) {
            // Mengambil ID produk yang dikirim dari form detail produk
            $produkId = $request->input('produk_id');

            // Mengambil jumlah beli dari form, ubah ke integer, dan pastikan minimal 1
            $qty = max(1, (int) $request->input('jumlah', 1));

            // Mengirim request HTTP GET ke endpoint /produks/{id} di server Go untuk mengambil detail produk
            $resProduk = Http::get(config('services.go_api.url') . '/produks/' . $produkId);

            // Mengecek apakah request ke Go gagal atau produk tidak ditemukan (4xx / 5xx)
            if ($resProduk->failed()) {
                // Kembalikan user ke halaman sebelumnya sambil menampilkan pesan error
                return back()->with('error', 'Produk tidak ditemukan.');
            }

            // Mengambil objek data produk dari key 'produk' JSON Go (fallback ke seluruh JSON jika tanpa wrapper)
            $produk = $resProduk->json('produk') ?? $resProduk->json();

            // Mengambil harga satuan produk dan mengubahnya menjadi integer (default 0 jika kosong)
            $harga = (int) ($produk['harga'] ?? 0);

            // Membungkus 1 produk tersebut ke dalam struktur array $items yang sama persis dengan format keranjang
            // Tujuannya agar view resources/views/pesanan/checkout.blade.php bisa dipakai bersama tanpa diubah
            $items = [
                [
                    // Diisi null karena item ini dibeli langsung (tidak berasal dari tabel keranjangs)
                    'id' => null,
                    // Menyimpan ID produk untuk keperluan proses simpan pesanan nantinya
                    'produk_id' => $produkId,
                    // Menyimpan jumlah beli yang sudah dipastikan minimal 1
                    'jumlah' => $qty,
                    // Menyimpan seluruh data detail produk (nama_produk, harga, gambar, dll.)
                    'produk' => $produk,
                ],
            ];

            // Menghitung total harga sementara (harga satuan × jumlah beli)
            $totalHarga = $harga * $qty;

            // Menampilkan halaman checkout sambil mengirim $items, $totalHarga, dan $user
            return view('pesanan.checkout', compact('items', 'totalHarga', 'user'));
        }

        // =========================================================================
        // KASUS 2: Datang dari halaman Keranjang (mengirim keranjang_ids[])
        // =========================================================================
        // Mengambil array ID baris keranjang yang dicentang user (default [] jika tidak ada)
        $keranjangIds = $request->input('keranjang_ids', []);

        // Mengambil array kuantitas terbaru dari input hidden form di keranjang
        $qtyInput = $request->input('qty', []);

        // Mengecek apakah tidak ada satu pun produk yang dicentang sebelum klik Checkout
        if (empty($keranjangIds)) {
            // Kembalikan user ke halaman keranjang dengan pesan error
            return back()->with('error', 'Pilih minimal 1 produk untuk checkout.');
        }

        // Mengirim request HTTP GET ke endpoint /keranjangs di Go sambil membawa Bearer token
        $res = Http::withToken($token)->get(config('services.go_api.url') . '/keranjangs');

        // Mengecek apakah request ambil data keranjang ke Go gagal
        if ($res->failed()) {
            // Kembalikan user ke halaman sebelumnya dengan pesan error
            return back()->with('error', 'Gagal memuat data keranjang.');
        }

        // Mengambil daftar seluruh item keranjang dari key 'keranjang' JSON Go (default [] jika null)
        $semuaKeranjang = $res->json('keranjang') ?? [];

        // Menyaring dan memperbarui data keranjang menggunakan Collection Laravel
        $items = collect($semuaKeranjang)
            // Filter: hanya ambil baris yang ID-nya (mendukung 'id' atau 'ID') ada di dalam $keranjangIds
            ->filter(fn($row) => in_array($row['id'] ?? $row['ID'], $keranjangIds))
            // Map: timpa nilai 'jumlah' tiap baris dengan qty terbaru dari form (wajib use ($qtyInput))
            ->map(function ($row) use ($qtyInput) {
                // Ambil ID baris keranjang saat ini (mendukung key 'id' atau 'ID')
                $cartId = $row['id'] ?? $row['ID'];
                // Pakai qty dari form jika ada, jika tidak pakai nilai 'jumlah' dari DB; minimal 1
                $row['jumlah'] = max(1, (int) ($qtyInput[$cartId] ?? ($row['jumlah'] ?? 1)));
                // Kembalikan baris yang sudah diperbarui
                return $row;
            })
            // Merapikan ulang indeks array agar berurutan mulai dari 0, 1, 2, dst.
            ->values()
            // Mengubah hasil Collection kembali menjadi array PHP biasa
            ->all();

        // Mengecek apakah setelah difilter ternyata tidak ada produk yang cocok
        if (empty($items)) {
            // Kembalikan user ke halaman sebelumnya dengan pesan error
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        // Menghitung total harga sementara dari seluruh item yang sudah diperbarui jumlahnya
        // Catatan keamanan: saat klik 'Buat Pesanan' nanti, backend Go WAJIB hitung ulang harga dari MySQL
        $totalHarga = collect($items)->sum(function ($row) {
            // Mengambil data relasi produk dari hasil Preload Go (mendukung 'produk' atau 'Produk')
            $produk = $row['produk'] ?? ($row['Produk'] ?? []);
            // Mengambil harga satuan produk sebagai integer (default 0)
            $harga = (int) ($produk['harga'] ?? 0);
            // Mengambil jumlah beli terbaru, minimal 1
            $qty = max(1, (int) ($row['jumlah'] ?? 1));
            // Mengembalikan subtotal satu item (harga × qty) untuk dijumlahkan oleh sum()
            return $harga * $qty;
        });

        // Menampilkan halaman checkout sambil mengirim $items, $totalHarga, dan $user
        return view('pesanan.checkout', compact('items', 'totalHarga', 'user'));
    }

    public function store(Request $request)
    {
        // Memproses form checkout dari checkout.blade.php
        $request->validate([
            // Validasi seluruh data yang dikirim form sebelum diteruskan ke API Go
            'items' => 'required|array|min:1', // Wajib berupa array produk dan minimal ada 1 produk
            'items.*.produk_id' => 'required|integer', // Setiap item wajib punya produk_id berupa angka bulat
            'items.*.qty' => 'required|integer|min:1', // Setiap item wajib punya qty berupa angka bulat minimal 1
            'alamat' => 'required|string', // Alamat pengiriman wajib diisi berupa teks
            'ongkir' => 'nullable|integer|min:0', // Ongkir opsional, jika ada harus angka bulat >= 0
            'biaya_layanan' => 'nullable|integer|min:0', // Biaya layanan opsional, jika ada harus angka bulat >= 0
        ]); // Penutup aturan validasi

        $token = session('token'); // Mengambil token JWT milik user dari session login

        // Ubah setiap produk_id & qty menjadi integer agar cocok dengan tipe data int64 di backend Go
        $items = collect($request->items)
            ->map(
                fn($item) => [
                    'produk_id' => (int) $item['produk_id'], // ID produk sebagai integer
                    'qty' => (int) $item['qty'], // Jumlah beli sebagai integer
                ],
            )
            ->values()
            ->all(); // Rapikan indeks array (0, 1, 2, ...) lalu ubah ke array PHP biasa

        // Kirim data checkout lengkap (semua produk + ongkir + biaya layanan) ke endpoint POST /api/pesanans di Go
        $response = Http::withToken($token) // Sertakan header Authorization: Bearer <token>
            ->post('http://localhost:8080/api/pesanans', [
                // Endpoint pembuatan pesanan di server Go
                'items' => $items, // Daftar seluruh produk yang di-checkout
                'alamat' => $request->alamat, // Alamat pengiriman user
                'ongkir' => (int) ($request->ongkir ?? 0), // Nominal ongkos kirim (default 0 jika gratis)
                'biaya_layanan' => (int) ($request->biaya_layanan ?? 1000), // Biaya layanan (default Rp 1.000)
            ]); // Penutup request POST

        if ($response->failed()) {
            // Jika API Go mengembalikan status HTTP 4xx atau 5xx
            $pesanError = $response->json('error') ?? 'Gagal membuat pesanan'; // Ambil pesan error dari JSON Go atau fallback
            return back()->with('error', $pesanError); // Kembali ke halaman checkout sambil menampilkan pesan error
        } // Penutup blok if gagal

        $redirectUrl = $response->json('redirect_url'); // Ambil link halaman pembayaran Midtrans dari response JSON Go

        if ($redirectUrl) {
            // Jika redirect_url tersedia
            return redirect()->away($redirectUrl); // Arahkan browser user langsung ke halaman pembayaran Midtrans
        } // Penutup blok if redirectUrl

        return back()->with('error', 'Link pembayaran Midtrans tidak ditemukan'); // Jika kosong, balik dengan pesan error
    } // Penutup fungsi store
    public function pesanan($encryptedOrderId)
    {
        try {
            $orderId = Crypt::decryptString($encryptedOrderId);
        } catch (DecryptException $e) {
            return redirect()
                ->route('akun.index', ['status' => 'semua'])
                ->with('error', 'Link pesanan tidak valid.');
        }

        $Keranjangcontroller = new KeranjangController();
        $token = session('token');

        if (!is_string($token) || $token === '') {
            return $Keranjangcontroller->menujulogin('Silakan login terlebih dahulu.', true);
        }

        $res = $Keranjangcontroller->apipublic($token)->get($Keranjangcontroller->baseUrlpub() . '/pesanans/' . $orderId);

        if ($res->failed()) {
            return redirect()
                ->route('akun.index', ['status' => 'semua'])
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $pesanan = $res->json('pesanan') ?? [];

        return view('pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, $orderId)
    {
        // Membuat method updateStatus yang menerima $request (data form) dan $orderId (dari URL)
        $Keranjangcontroller = new KeranjangController(); // Membuat instance KeranjangController untuk memakai helper apipublic, baseUrlpub, dan menujulogin
        $token = session('token'); // Mengambil token JWT milik user yang tersimpan di session

        if (!is_string($token) || $token === '') {
            // Mengecek apakah token bukan string atau kosong (berarti belum login)
            return $Keranjangcontroller->menujulogin('Silakan login terlebih dahulu.', true); // Arahkan user ke halaman login beserta pesan error
        } // Penutup blok if cek token

        $request->validate([
            // Menjalankan validasi terhadap input yang dikirim dari form Blade
            'status' => 'required|in:dibatalkan,pesanan selesai', // Field status wajib ada dan nilainya hanya boleh "dibatalkan" atau "pesanan selesai"
        ]); // Penutup blok validasi

        try {
            // Mulai blok try-catch agar aplikasi tidak error 500 jika server Go sedang mati/timeout
            $res = $Keranjangcontroller
                ->apipublic($token) // Menyiapkan HTTP client dengan header Authorization: Bearer <token>
                ->put($Keranjangcontroller->baseUrlpub() . '/pesanans/' . $orderId . '/status', [
                    // Mengirim HTTP PUT ke endpoint Go sesuai orderId
                    'status' => $request->input('status'), // Mengirim body JSON berisi key 'status' dari input form
                ]); // Penutup pemanggilan PUT
        } catch (ConnectionException $e) {
            // Menangkap error jika koneksi ke server API Go gagal
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.'); // Kembali ke halaman sebelumnya sambil membawa pesan error
        } // Penutup blok catch

        if ($res->status() === 401) {
            // Cek apakah API Go membalas 401 (token JWT tidak valid atau kedaluwarsa)
            return $Keranjangcontroller->menujulogin('Sesi kamu sudah habis, silakan login ulang.', true); // Paksa user login ulang
        } // Penutup blok if cek 401

        if ($res->failed()) {
            // Cek apakah API Go mengembalikan status error (selain 2xx, misalnya 400/404/500)
            return back()->with('error', $res->json('message') ?? 'Gagal memperbarui status pesanan.'); // Kembali dengan pesan error dari Go (atau default jika kosong)
        } // Penutup blok if cek failed

        return redirect('/akun?status=dibatalkan')->with('success', $res->json('message') ?? 'Status pesanan berhasil diperbarui.'); // Jika berhasil (200 OK), kembali ke halaman sebelumnya dengan pesan sukses
    } // Penutup method updateStatus
}
