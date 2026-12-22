<?php // Tag pembuka wajib supaya server tahu isi file ini adalah kode PHP

// Lokasi namespace agar Laravel bisa menemukan class ini
namespace App\Http\Controllers;

// Class error yang dilempar saat koneksi ke API Go putus / server Go mati / timeout
use Illuminate\Http\Client\ConnectionException;
// Class untuk membaca input form HTTP yang dikirim user
use Illuminate\Http\Request;
// Facade Http untuk mengirim request ke API Go (seperti Postman versi PHP)
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

// Mendefinisikan controller; "extends Controller" mewarisi fitur dasar controller Laravel
class KeranjangController extends Controller
{
    // Helper private (hanya bisa dipanggil dari dalam class ini) untuk melempar user ke halaman login
    // string $pesan = teks pesan error wajib; bool $halamanIni = false -> default false kalau tidak diisi
    private function keLogin(string $pesan, bool $halamanIni = false)
    {
        // Hapus token lama/basi dari session supaya tidak dipakai ulang
        session()->forget('token');

        // Jika $halamanIni true (halaman GET seperti /keranjang) simpan URL sekarang;
        // jika false (aksi POST/PUT/DELETE) simpan URL halaman sebelumnya (misal /produk/5)
       $asal = $halamanIni ? URL::full() : URL::previous();
        // Ambil alamat dasar aplikasi Laravel dan buang "/" di ujung agar pengecekan prefix akurat
        $base = rtrim(url('/'), '/');

        // Ambil URL halaman login dari route bernama 'login'
        $login = route('login');

        // Pastikan URL tujuan benar-benar milik web sendiri (cegah open redirect ke domain luar
        // seperti localhost:8000.evil.com) dan bukan halaman /login itu sendiri (cegah loop login)
        $aman = ($asal === $base || str_starts_with($asal, $base . '/'))
            && $asal !== $login
            && !str_starts_with($asal, $login . '?')
            && !str_starts_with($asal, $login . '/');

        // Simpan URL tujuan aman ke 'url.intended' (kalau tidak aman, pakai beranda "/")
        session(['url.intended' => $aman ? $asal : $base . '/']);

        // Arahkan user ke halaman login sambil menitipkan pesan error sementara di session
        // Catatan: kalau route login belum punya ->name('login'), ganti route('login') jadi url('/login')
        return redirect()->route('login')->with('error', $pesan);
    }

    function menujulogin(string $pesan, bool $halamanIni = false){
        return $this->keLogin($pesan,$halamanIni);
    }

    // Helper private untuk menyiapkan request HTTP ke Go dengan token yang sudah dipastikan string valid
    private function api(string $token)
    {
        // withToken() pasang header "Authorization: Bearer <token>"
        // asJson() kirim body sebagai JSON agar bisa dibaca ShouldBindJSON di Go
        // timeout(5) batasi waktu tunggu 5 detik supaya halaman tidak menggantung kalau Go macet
        return Http::withToken($token)->asJson()->timeout(5);
    }

    function apipublic(string $token){
        return $this->api($token);
    }

    // Helper private untuk mengambil URL dasar API Go; ": string" wajib mengembalikan teks
    private function baseUrl(): string
    {
        // (string) cegah TypeError kalau config null; rtrim buang "/" berlebih di ujung agar tidak jadi "//keranjangs"
        return rtrim((string) config('services.go_api.url', ''), '/');
    }

    function baseUrlpub(){
       return $this->baseUrl();
    }
    // Menampilkan halaman keranjang user yang sedang login (GET /keranjang)
    public function index()
    {
        // 1. Ambil token dari session sebelum melakukan request apa pun ke Go
        $token = session('token');

        // 2. Pastikan token ada dan bertipe teks; kalau tidak, arahkan ke login dan simpan URL /keranjang (true)
        if (!is_string($token) || $token === '') {
            return $this->keLogin('Silakan login terlebih dahulu.', true);
        }

        // 3. Gunakan try-catch supaya aplikasi tidak crash 500 kalau server Go sedang mati/timeout
        try {
            // Kirim GET ke <baseUrl>/keranjangs sambil membawa Bearer token
            $res = $this->api($token)->get($this->baseUrl() . '/keranjangs');
        } catch (ConnectionException $e) {
            // session()->now() menitipkan pesan error untuk render halaman saat ini saja (tanpa redirect)
            session()->now('error', 'Server API sedang tidak bisa dihubungi.');
            // Tetap tampilkan halaman keranjang dengan array kosong agar Blade tidak error
            return view('keranjang.index', ['items' => []]);
        }

        // 4. "===" cek sama persis nilai & tipe; 401 berarti token ditolak/expired oleh Go
        if ($res->status() === 401) {
            return $this->keLogin('Sesi kamu sudah habis, silakan login ulang.', true);
        }

        // 5. Kalau Go balas 4xx/5xx selain 401, jangan diam-diam dianggap keranjang kosong
        if ($res->failed()) {
            // Tampilkan pesan error dari JSON Go, atau pesan cadangan kalau kosong
            session()->now('error', $res->json('message') ?? 'Gagal memuat keranjang.');
            // Isi $items kosong supaya perulangan @foreach di Blade tetap aman
            $items = [];
        } else {
            // Jika sukses (2xx), ambil isi key 'keranjang'; "?? []" ubah null (slice kosong Go) jadi array kosong
            $items = $res->json('keranjang') ?? [];
        }

        // 6. Render resources/views/keranjang/index.blade.php sambil mengirim $items (singkatan dari ['items' => $items])
        return view('keranjang.index', compact('items'));
    }

    function count(){
        $res = Http::get(config('services.go_api.url') . '/count');
             $cartCount = $res->json('total', 0);

             return view('layouts.app', compact('cartCount'));

    }

    // Menambahkan produk ke keranjang dari halaman detail produk (POST /keranjang)
    public function store(Request $request)
    {
        // 1. Cek token dulu di paling atas sebelum validasi (user belum login langsung ke halaman login)
        $token = session('token');
        if (!is_string($token) || $token === '') {
            return $this->keLogin('Silakan login terlebih dahulu.');
        }

        // 2. Validasi input form sebelum dikirim ke Go (jika gagal, otomatis kembali ke halaman sebelumnya + $errors)
        $data = $request->validate([
            // produk_id wajib ada, bilangan bulat, minimal 1
            'produk_id' => 'required|integer|min:1',
            // jumlah boleh kosong ("" diubah Laravel jadi null oleh middleware bawaan), tapi kalau diisi wajib >= 1
            'jumlah'    => 'required|integer|min:1',
        ]);

        // 3. Kirim POST JSON ke /keranjangs; tangkap ConnectionException kalau Go mati/timeout
        try {
            $res = $this->api($token)->post($this->baseUrl() . '/keranjangs', [
                // (int) ubah teks angka dari HTML (misal "5") menjadi integer (5) agar cocok dengan struct Go
                'produk_id' => (int) $data['produk_id'],
                // Kalau null atau tidak dikirim, otomatis jadi 1 (tidak lagi berubah jadi 0 saat input "")
                'jumlah'    => (int) ($data['jumlah'] ?? 1)
                ,

                // dd($data['jumlah'])
            ]);
        } catch (ConnectionException $e) {
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.');
        }

        // 4. Jika token sudah tidak valid di Go (401), hapus session dan arahkan ke login
        if ($res->status() === 401) {
            return $this->keLogin('Sesi kamu sudah habis, silakan login ulang.');
        }

        // 5. Jika Go menolak (misal stok habis / produk tidak ada), balik sambil bawa pesan error dari Go
        if ($res->failed()) {
            return back()->with('error', $res->json('message') ?? 'Gagal menambah ke keranjang.');
        }

        // 6. Sukses: tetap di halaman detail produk sambil tampilkan pesan sukses
        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk di keranjang (PUT /keranjang)
    public function update(Request $request)
    {
        // 1. Cek token dulu di paling atas
        $token = session('token');
        if (!is_string($token) || $token === '') {
            return $this->keLogin('Silakan login terlebih dahulu.');
        }

        // 2. Validasi produk_id dan jumlah (keduanya wajib bilangan bulat minimal 1)
        $data = $request->validate([
            'produk_id' => 'required|integer|min:1',
            'jumlah'    => 'required|integer|min:1',
        ]);

        // 3. Kirim PUT JSON ke /keranjangs; tangkap error koneksi kalau server Go mati/timeout
        try {
            $res = $this->api($token)->put($this->baseUrl() . '/keranjangs', [
                'produk_id' => (int) $data['produk_id'],
                'jumlah'    => (int) $data['jumlah'],
            ]);
        } catch (ConnectionException $e) {
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.');
        }

        // 4. Jika Go membalas 401, hapus token basi dan arahkan ke login
        if ($res->status() === 401) {
            return $this->keLogin('Sesi kamu sudah habis, silakan login ulang.');
        }

        // 5. Jika update gagal (misal jumlah > stok), balik sambil bawa pesan error
        if ($res->failed()) {
            return back()->with('error', $res->json('message') ?? 'Gagal mengubah jumlah.');
        }

        // 6. Sukses: muat ulang halaman keranjang untuk menampilkan jumlah terbaru dari Go
        return back();
    }

    // Menghapus produk dari keranjang (DELETE /keranjang)
    public function destroy(Request $request)
    {
        // 1. Cek token dulu di paling atas
        $token = session('token');
        if (!is_string($token) || $token === '') {
            return $this->keLogin('Silakan login terlebih dahulu.');
        }

        // 2. Validasi produk_id wajib bilangan bulat minimal 1
        $data = $request->validate([
            'produk_id' => 'required|integer|min:1',
        ]);

        // 3. Kirim DELETE JSON berisi produk_id ke /keranjangs
        // shortcut: DELETE memakai JSON body agar cocok dengan endpoint Go saat ini;
        // kalau nanti ditaruh di belakang proxy/CDN yang membuang body DELETE, pindah produk_id ke URL (:id)
        try {
            $res = $this->api($token)->delete($this->baseUrl() . '/keranjangs', [
                'produk_id' => (int) $data['produk_id'],
            ]);
        } catch (ConnectionException $e) {
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.');
        }

        // 4. Jika Go membalas 401, hapus token basi dan arahkan ke login
        if ($res->status() === 401) {
            return $this->keLogin('Sesi kamu sudah habis, silakan login ulang.');
        }

        // 5. Jika hapus gagal di Go, balik sambil bawa pesan error
        if ($res->failed()) {
            return back()->with('error', $res->json('message') ?? 'Gagal menghapus produk.');
        }

        // 6. Sukses: balik ke halaman keranjang sambil bawa pesan sukses
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
} // Kurung kurawal penutup class KeranjangController