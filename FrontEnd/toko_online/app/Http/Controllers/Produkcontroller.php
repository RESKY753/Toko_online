<?php

namespace App\Http\Controllers;

use Dba\Connection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ProdukController extends Controller
{
    // Menampilkan daftar semua produk di beranda (GET /)
    public function index()
    {
        // Kirim GET request ke endpoint publik /produks di Go (tidak perlu token)
        $res = Http::get(config('services.go_api.url') . '/produks');

        // Operator ternary (kondisi ? benar : salah):
        // Kalau request sukses, ambil isi key 'produk'; kalau tidak dibungkus 'produk', ambil JSON utuhnya; kalau gagal/kosong, pakai array kosong []
        $produks = $res->successful() ? $res->json('produk') ?? ($res->json() ?? []) : [];

        // compact('produks') mengubah variabel menjadi array ['produks' => $produks] lalu dikirim ke home.blade.php
        return view('home', compact('produks'));
    }

    function arsipProduk()
    {
        $token = session('token');

        $res = Http::withToken($token)->get(config('services.go_api.url') . '/produks/arsip');

        $produks = $res->successful() ? $res->json('produk') ?? ($res->json() ?? []) : [];
        return view('seller.arsip', compact('produks'));
    }
    public function indexSeller()
    {
        // Kirim GET request ke endpoint publik /produks di Go (tidak perlu token)
        $res = Http::get(config('services.go_api.url') . '/produks');
        $respone = Http::get(config('services.go_api.url') . '/pesanans');

        // Operator ternary (kondisi ? benar : salah):
        // Kalau request sukses, ambil isi key 'produk'; kalau tidak dibungkus 'produk', ambil JSON utuhnya; kalau gagal/kosong, pakai array kosong []
        $produks = $res->successful() ? $res->json('produk') ?? ($res->json() ?? []) : [];
        $pesanan = $respone->successful() ? $res->json('pesanan') ?? ($respone->json() ?? []) : [];

        $koleksi = collect($pesanan);

        $perlu_dikirim = $koleksi->where('PaymentStatus', 'paid')->count() ?? 0;
        $selesai = $koleksi->where('status', 'pesanan selesai')->count() ?? 0;
        // compact('produks') mengubah variabel menjadi array ['produks' => $produks] lalu dikirim ke home.blade.php
        return view('seller.dashboard', compact('produks', 'perlu_dikirim', 'selesai'));
    }

    // Menampilkan halaman detail 1 produk berdasarkan ID di URL (GET /produk/{id})
    public function show($id)
    {
        // Menggabungkan ID dari URL ke endpoint /produks/{id} di Go (tanda titik '.' di PHP untuk gabung string)
        $res = Http::get(config('services.go_api.url') . '/produks/' . $id);

        // Kalau produk tidak ditemukan atau request error, tampilkan halaman 404 bawaan Laravel
        if ($res->failed()) {
            abort(404, 'Produk tidak ditemukan.');
        }

        // Ambil produk 1 produk dari response JSON Go
        $produk = $res->json('produk') ?? $res->json();

        // Kirim variabel $produk ke resources/views/produk/show.blade.php
        return view('produk.show', compact('produk'));
    }

    function create()
    {
        return view('seller.produk.create');
    }
    function store(Request $request)
    {
        // Mendefinisikan method store yang menerima objek HTTP Request dari form Blade
        // 1. Cek token dulu di paling atas sebelum validasi
        $token = session('token'); // Mengambil JWT token yang tersimpan di session saat user login
        $auth = new KeranjangController(); // Membuat instance KeranjangController untuk memanggil helper redirect login

        if (!is_string($token) || $token === '') {
            // Mengecek apakah token tidak ada, bukan teks, atau string kosong
            return $auth->menujulogin('Silakan login terlebih dahulu.'); // Jika belum login, hentikan proses dan arahkan ke halaman login
        }

        // 2. Validasi input form sebelum dikirim ke Go
        $request->validate([
            // Memvalidasi semua data yang masuk dari form; jika gagal, otomatis kembali ke form dengan $errors
            'nama_produk' => 'required', // nama_produk wajib diisi (tidak boleh kosong)
            'stok' => 'required|integer|min:1', // stok wajib diisi, harus bilangan bulat, dan minimal 1
            'deskripsi' => 'required', // deskripsi wajib diisi
            'harga' => 'required|numeric|min:1', // harga wajib diisi, harus berupa angka, dan minimal 1
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // gambar wajib ada, harus file gambar (jpg/jpeg/png/webp), maksimal 2048 KB (2MB)
        ]);

        // 3. Siapkan request multipart + attach file gambar
        try {
            // Mulai blok try untuk menangkap error jika server Go sedang mati/tidak merespons
            $file = $request->file('gambar'); // Mengambil objek file gambar yang diupload dari input name="gambar"

            $res = Http::withToken($token) // Membuat HTTP client Laravel dengan header Authorization: Bearer <token>
                ->asMultipart() // Mengubah format pengiriman menjadi multipart/form-data agar bisa dibaca oleh c.PostForm di Gin
                ->attach(
                    // Melampirkan file biner ke dalam request multipart
                    'gambar', // Nama key/field file yang dikirim (harus sama persis dengan c.FormFile("gambar") di Go)
                    file_get_contents($file->getRealPath()), // Membaca isi asli file dari lokasi temporary server PHP
                    $file->getClientOriginalName(), // Mengirim nama asli file beserta ekstensinya (misal: sepatu.jpg)
                )
                ->post(config('services.go_api.url') . '/produks', [
                    // Mengirim HTTP POST ke endpoint Go (/produks) beserta data teks di bawah ini
                    ['name' => 'nama_produk', 'contents' => (string) $request->nama_produk], // Mengirim field teks 'nama_produk' dalam format multipart (name & contents)
                    ['name' => 'stok', 'contents' => (string) $request->stok], // Mengirim field 'stok' yang dikonversi ke string karena c.PostForm Go membaca string
                    ['name' => 'deskripsi', 'contents' => (string) $request->deskripsi], // Mengirim field teks 'deskripsi'
                    ['name' => 'harga', 'contents' => (string) $request->harga], // Mengirim field 'harga' yang dikonversi ke string
                ]);
        } catch (ConnectionException $e) {
            // Menangkap error koneksi (misalnya server Go belum di-run atau timeout)
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.'); // Kembali ke halaman sebelumnya sambil membawa pesan error koneksi
        }

        // 4. Jika token sudah tidak valid di Go (401)
        if ($res->status() === 401) {
            // Mengecek apakah API Go membalas status HTTP 401 Unauthorized (token expired/salah)
            return $auth->menujulogin('Sesi kamu sudah habis, silakan login ulang.'); // Hapus sesi/arahkan user kembali ke halaman login
        }

        // 5. Jika Go menolak
        if ($res->failed()) {
            // Mengecek apakah response dari Go berstatus error (4xx atau 5xx)
            return back()
                ->with('error', $res->json('message') ?? 'Gagal menambah produk.')
                ->withInput(); // Kembali ke form dengan pesan error dari Go + simpan isian form lama (withInput)
        }

        // 6. Sukses
        return redirect()->route('indexSeller')->with('success', 'Produk berhasil ditambahkan'); // Redirect ke named route 'indexSeller' sambil membawa flash message sukses
    }

    function delete(Request $request, $id)
    {
        $token = session('token');
        $auth = new KeranjangController(); // Membuat instance KeranjangController untuk memanggil helper redirect login

        if (!is_string($token) || $token === '') {
            // Mengecek apakah token tidak ada, bukan teks, atau string kosong
            return $auth->menujulogin('Silakan login terlebih dahulu.'); // Jika belum login, hentikan proses dan arahkan ke halaman login
        }
        try {
            $res = Http::withToken($token)->put(config('services.go_api.url') . '/produks/' . $id . '/status', [
                'status' => $request->status,
            ]);
        } catch (ConnectionException) {
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.'); // Kembali ke halaman sebelumnya sambil membawa pesan error koneksi
        }
        // 4. Jika token sudah tidak valid di Go (401)
        if ($res->status() === 401) {
            // Mengecek apakah API Go membalas status HTTP 401 Unauthorized (token expired/salah)
            return $auth->menujulogin('Sesi kamu sudah habis, silakan login ulang.'); // Hapus sesi/arahkan user kembali ke halaman login
        }

        // 5. Jika Go menolak
        if ($res->failed()) {
            // Mengecek apakah response dari Go berstatus error (4xx atau 5xx)
            return back()
                ->with('error', $res->json('message') ?? 'Gagal menghapus produk.')
                ->withInput(); // Kembali ke form dengan pesan error dari Go + simpan isian form lama (withInput)
        }

        return back()->with('success', 'Data berhasil dihapus');
    }

    function pulihkan(Request $request, $id)
    {
        $token = session('token');

        $auth = new KeranjangController(); // Membuat instance KeranjangController untuk memanggil helper redirect login

        if (!is_string($token) || $token === '') {
            // Mengecek apakah token tidak ada, bukan teks, atau string kosong
            return $auth->menujulogin('Silakan login terlebih dahulu.'); // Jika belum login, hentikan proses dan arahkan ke halaman login
        }
        try {
            $res = Http::withToken($token)->put(config('services.go_api.url') . '/produks/' . $id . '/pulihkan', [
                'status' => $request->status,
            ]);
        } catch (ConnectionException) {
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.'); // Kembali ke halaman sebelumnya sambil membawa pesan error koneksi
        }
        // 4. Jika token sudah tidak valid di Go (401)
        if ($res->status() === 401) {
            // Mengecek apakah API Go membalas status HTTP 401 Unauthorized (token expired/salah)
            return $auth->menujulogin('Sesi kamu sudah habis, silakan login ulang.'); // Hapus sesi/arahkan user kembali ke halaman login
        }

        // 5. Jika Go menolak
        if ($res->failed()) {
            // Mengecek apakah response dari Go berstatus error (4xx atau 5xx)
            return back()
                ->with('error', $res->json('message') ?? 'Gagal memulihkan produk.')
                ->withInput(); // Kembali ke form dengan pesan error dari Go + simpan isian form lama (withInput)
        }

        return back()->with('success', 'Data berhasil dipulihkan');
    }

    function Edit($idcript)
    {
        try {
            // 1. Dekripsi dulu di Laravel agar kembali jadi angka ID asli (misal: 5)
            $id = Crypt::decryptString($idcript);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404, 'ID produk tidak valid');
        }
        $res = Http::get(config('services.go_api.url') . '/produks/' . $id);

        $produk = $res->json('produk') ?? $res->json();

        return view('seller.produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        // 1. Jika ID dari URL terenkripsi, dekripsi dulu jadi angka asli sebelum ke Go

        // 2. Validasi input (gambar nullable karena boleh tidak diganti)
        $request->validate(
            [
                'nama_produk' => 'required',
                'kategori' => 'required',
                'deskripsi' => 'required',
                'harga' => 'required|integer|min:0',
                'stok' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ],
            [
                'nama_produk.required' => 'Nama produk wajib diisi',
                'kategori.required' => 'Kategori wajib dipilih',
                'deskripsi.required' => 'Deskripsi produk wajib diisi',
                'harga.required' => 'Harga produk wajib diisi',
                'harga.integer' => 'Harga wajib berupa angka',
                'stok.required' => 'Stok produk wajib diisi',
                'stok.integer' => 'Stok wajib berupa angka',
                'gambar.image' => 'File wajib berupa gambar',
                'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WEBP',
                'gambar.max' => 'Ukuran gambar maksimal 2MB',
            ],
        );

        // 3. Siapkan request ke Go dengan token JWT (jika route Go pakai middleware auth)
        $http = Http::withToken(session('token'))->asMultipart();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $http = $http->attach('gambar', file_get_contents($file->getRealPath()), $file->getClientOriginalName());
        }

        $res = $http->put(config('services.go_api.url') . '/produks/' . $id, [['name' => 'nama_produk', 'contents' => $request->nama_produk], ['name' => 'deskripsi', 'contents' => $request->deskripsi ?? ''], ['name' => 'harga', 'contents' => (string) $request->harga], ['name' => 'stok', 'contents' => (string) $request->stok]]);

        if ($res->successful()) {
            return redirect()->route('indexSeller')->with('success', 'Produk berhasil diperbarui!');
        }

        return back()
            ->withInput()
            ->with('error', $res->json('message') ?? 'Gagal memperbarui produk.');
    }
}
