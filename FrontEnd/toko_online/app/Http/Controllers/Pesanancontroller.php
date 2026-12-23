<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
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
        // Membuat fungsi store untuk memproses checkout, menerima data form lewat $request
        // Kurung kurawal pembuka fungsi store
        $request->validate([
            // Memulai validasi data yang dikirim dari form sebelum diproses
            'produk_id' => 'required|integer', // produk_id wajib diisi dan harus berupa angka bulat
            'qty' => 'required|integer|min:1', // qty wajib diisi, angka bulat, dan minimal 1
            'alamat' => 'required|string', // alamat wajib diisi dan harus berupa teks (string)
        ]); // Penutup aturan validasi

        $token = session('token'); // Mengambil token JWT yang sebelumnya disimpan di session saat user login ke API Go

        $response = Http::withToken($token) // Menyiapkan HTTP client Laravel dengan header Authorization: Bearer <token>
            ->post('http://localhost:8080/api/pesanans', [
                // Mengirim HTTP POST ke endpoint pembuatan pesanan di backend Go
                'produk_id' => (int) $request->produk_id, // Mengubah produk_id jadi integer (karena dari form HTML selalu string) agar cocok dengan int64 di Go
                'qty' => (int) $request->qty, // Mengubah qty jadi integer agar tidak ditolak oleh validasi JSON di Go
                'alamat' => $request->alamat, // Mengirim teks alamat pengiriman ke Go
            ]); // Penutup body JSON dan pengiriman request POST

        if ($response->failed()) {
            // Mengecek apakah response dari Go gagal (status HTTP 4xx atau 5xx)
            $pesanError = $response->json('error') ?? 'Gagal membuat pesanan'; // Ambil pesan dari key "error" JSON Go; jika kosong pakai teks default
            return back()->with('error', $pesanError); // Kembalikan user ke halaman sebelumnya sambil membawa pesan error di flash session
        } // Penutup blok if gagal

        $redirectUrl = $response->json('redirect_url'); // Mengambil nilai redirect_url (link halaman bayar Midtrans) dari JSON balasan Go

        if ($redirectUrl) {
            // Mengecek apakah redirect_url benar-benar ada dan tidak kosong
            return redirect()->away($redirectUrl); // Mengarahkan browser user ke domain luar (halaman pembayaran Midtrans)
        } // Penutup blok if redirectUrl

        return back()->with('error', 'Link pembayaran Midtrans tidak ditemukan'); // Jika redirect_url ternyata kosong, balik ke halaman sebelumnya dengan pesan error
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
}
