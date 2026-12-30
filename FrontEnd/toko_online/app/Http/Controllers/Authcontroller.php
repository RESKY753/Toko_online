<?php

namespace App\Http\Controllers;

// Request dipakai untuk membaca & memvalidasi input dari form HTML

use Carbon\Laravel\ServiceProvider;
use Illuminate\Http\Request;
// Http facade dipakai untuk menembak endpoint API Go (mirip fungsi fetch/curl)
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class AuthController extends Controller
{
    // Menampilkan halaman form login (GET /login)
    public function showLogin()
    {
        // Merender file resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // Memproses submit form login (POST /login)
    public function login(Request $request)
    {
        // Validasi input form; kalau gagal, Laravel otomatis kembali ke halaman login dengan pesan error
        // Hasil validasi (hanya email & password yang lolos) disimpan ke variabel $credentials
        $credentials = $request->validate([
            'email' => 'required|email', // Wajib diisi dan format harus email
            'password' => 'required', // Wajib diisi
        ]);

        // Mengirim POST request berisi email & password (format JSON) ke endpoint /login di server Go
        $res = Http::post(config('services.go_api.url') . '/login', $credentials);

        // Mengecek apakah response dari Go gagal (status 4xx seperti 401/400 atau 5xx)
        if ($res->failed()) {
            // Kembali ke halaman sebelumnya
            return back()
                // Simpan input email lama biar user tidak perlu ketik ulang (password sengaja tidak dikembalikan)
                ->withInput($request->only('email'))
                // Kirim pesan error dari JSON Go ($res->json('message')), kalau kosong pakai teks cadangan (??)
                ->with('error', $res->json('message') ?? 'Email atau password salah.');
        }

        // Membuat ulang ID session untuk mencegah serangan session fixation (wajib saat login berhasil)
        $request->session()->regenerate();
        // Menyimpan token JWT dan data user dari response Go ke dalam session Laravel
        session([
            'token' => $res->json('token'), // Dipakai nanti di header Bearer saat akses keranjang/pesanan
            'user' => $res->json('user'), // Dipakai di Blade (misal menampilkan username di navbar)
            'role' => $res->json('user.role') ?? '', // Dipakai di Blade (misal menampilkan username di navbar)
        ]);

        if (session('role') === 'costumer') {
            return redirect()->route('home');
        } elseif (session('role') === 'admin') {
            return redirect()->route('indexSeller');
        } else {
            return redirect()->back()->with('error', 'user tidak terdaftar');
        }
        // Arahkan user ke halaman beranda/katalog setelah login sukses
    }
    // Menampilkan halaman form register (GET /register)
    public function showRegister()
    {
        // Merender file resources/views/auth/register.blade.php
        return view('auth.register');
    }

    // Memproses submit form register (POST /register)
    public function register(Request $request)
    {
        // Validasi semua field agar cocok dengan aturan struct input & kolom tabel users di Go
        $data = $request->validate([
            'username' => 'required|max:40', // Wajib, maks 40 karakter
            'email' => 'required|email|max:80', // Wajib, email valid, maks 80 karakter
            'password' => 'required|min:6', // Wajib, min 6 karakter
            'no_hp' => 'required|max:15', // Wajib, maks 15 karakter (string)
            'alamat' => 'required', // Wajib diisi
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan', // Wajib, nilainya harus persis salah satu ini
        ]);

        // Kirim data registrasi sebagai POST JSON ke endpoint /register di Go
        $res = Http::post(config('services.go_api.url') . '/register', $data);

        // Jika Go mengembalikan error (misal 409 email sudah terdaftar atau 400 data tidak valid)
        if ($res->failed()) {
            return back()
                // Kembalikan semua input form kecuali password biar aman
                ->withInput($request->except('password'))
                // Tampilkan pesan error dari Go ke user
                ->with('error', $res->json('message') ?? 'Registrasi gagal.');
        }

        // Kalau registrasi sukses, arahkan ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // Memproses tombol logout (POST /logout)
    public function logout(Request $request)
    {
        // Menghapus seluruh data session (termasuk 'token' dan 'user') lalu mengacak ID session
        $request->session()->invalidate();
        // Membuat ulang token CSRF baru agar form berikutnya tetap aman
        $request->session()->regenerateToken();

        // Kembalikan user ke halaman login
        return redirect()->route('login');
    }

    // Mendefinisikan method publik akun() agar bisa dipanggil langsung oleh route Laravel
    public function akun(Request $request)
    {
        // Method akun menerima $request untuk membaca parameter URL seperti ?status=...
        $Keranjangcontroller = new KeranjangController(); // Membuat instance KeranjangController untuk memakai fungsi helper (menujulogin, apipublic, baseUrlpub)
        $token = session('token'); // Mengambil token JWT milik user yang tersimpan di session saat login

        if (!is_string($token) || $token === '') {
            // Cek jika token bukan string atau kosong (berarti user belum login)
            return $Keranjangcontroller->menujulogin('Silakan login terlebih dahulu.', true); // Arahkan kembali ke halaman login sambil membawa pesan error
        } // Penutup blok if cek token

        $statusRaw = $request->query('status'); // Mengambil nilai mentah ?status=... dari URL (contoh: "belum dibayar", atau null)
        $status = is_string($statusRaw) ? strtolower(trim($statusRaw)) : null; // Merapikan spasi dan mengubah ke huruf kecil agar mudah dicocokkan

        try {
            // Mulai blok try-catch agar aplikasi tidak error 500 jika server Go sedang mati/timeout
            $res = $Keranjangcontroller
                ->apipublic($token) // Menyiapkan HTTP client dengan header Authorization: Bearer <token>
                ->get($Keranjangcontroller->baseUrlpub() . '/usersbyid'); // API 1: Mengambil data profil user yang sedang login dari Go

            // Ambil SEMUA pesanan tanpa filter di URL agar kita bisa hitung jumlah badge per status sekaligus memfilter di Laravel
            $resPesanan = $Keranjangcontroller
                ->apipublic($token) // Menyiapkan HTTP client kedua dengan header Bearer token
                ->get($Keranjangcontroller->baseUrlpub() . '/pesanans'); // API 2: Mengambil seluruh daftar pesanan user dari Go
        } catch (ConnectionException $e) {
            // Menangkap error jika koneksi ke server API Go gagal
            session()->now('error', 'Server API sedang tidak bisa dihubungi.'); // Menitipkan pesan error sementara khusus untuk halaman ini
            $kosongCounts = [
                // Siapkan angka default 0 untuk semua tab saat API gagal terhubung
                'belum dibayar' => 0,
                'sedang dikemas' => 0,
                'dikirim' => 0,
                'pesanan selesai' => 0,
                'pesanan direturn' => 0,
            ];
            return view('akun.index', [
                // Tetap tampilkan halaman akun dengan data kosong agar tidak crash
                'items' => [], // Data profil dikosongkan
                'pesanans' => [], // Data pesanan dikosongkan
                'allPesanans' => [], // Data seluruh pesanan dikosongkan
                'status' => $status, // Tetap kirim status tab yang sedang aktif
                'counts' => $kosongCounts, // Kirim counts default 0
                'statusCounts' => $kosongCounts, // Alias agar Blade yang membaca $statusCounts juga aman
            ]); // Penutup return view saat server mati
        } // Penutup blok catch

        if ($res->status() === 401 || $resPesanan->status() === 401) {
            // Cek apakah salah satu API membalas 401 (token JWT tidak valid / kedaluwarsa)
            return $Keranjangcontroller->menujulogin('Sesi kamu sudah habis, silakan login ulang.', true); // Paksa user login ulang dan bersihkan sesi
        } // Penutup blok if cek 401

        if ($res->failed()) {
            // Cek apakah API profil user gagal (status bukan 2xx)
            session()->now('error', $res->json('message') ?? 'Gagal memuat informasi akun.'); // Tampilkan pesan error dari Go, atau teks default
            $items = []; // Isi $items dengan array kosong agar Blade tetap aman
        } else {
            // Jika API profil user berhasil (200 OK)
            $items = $res->json('user') ?? []; // Ambil isi key 'user' dari JSON balasan Go (default [] jika null)
        } // Penutup blok if-else profil

        $semuaPesanan = $resPesanan->failed() ? [] : $resPesanan->json('pesanan') ?? []; // Jika API pesanan gagal isi [], jika berhasil ambil isi key 'pesanan'

        // Daftar status yang dianggap sudah final (tidak boleh lagi dianggap belum dibayar / pending)
        $statusFinal = ['dibatalkan', 'pesanan selesai', 'pesanan direturn']; // Hanya 3 status ini yang mengunci status pesanan

        $counts = [
            // Menyiapkan wadah penghitung jumlah pesanan untuk badge oranye di strip atas
            'belum dibayar' => 0, // Counter awal tab Belum Dibayar
            'sedang dikemas' => 0, // Counter awal tab Dikemas
            'dikirim' => 0, // Counter awal tab Dikirim
            'pesanan selesai' => 0, // Counter awal tab Selesai
            'pesanan direturn' => 0, // Counter awal tab Direturn
        ]; // Penutup inisialisasi array $counts

        // Melakukan iterasi pada setiap pesanan untuk normalisasi status, batas waktu 24 jam, dan URL pembayaran
        $semuaPesanan = collect($semuaPesanan)
            ->map(function ($p) use ($statusFinal, &$counts) {
                // Pakai &$counts (by reference) agar nilainya ikut ter-update di luar map
                $pay = strtolower(trim($p['payment_status'] ?? '')); // Ambil payment_status dari Go, rapikan spasi & ubah ke huruf kecil
                $st = strtolower(trim($p['status'] ?? '')); // Ambil status pengiriman dari Go, rapikan spasi & ubah ke huruf kecil

                $createdAt = !empty($p['created_at']) ? \Carbon\Carbon::parse($p['created_at']) : null; // Ubah string tanggal created_at jadi objek Carbon (atau null jika kosong)
                $batasBayar = $createdAt ? $createdAt->copy()->addDay() : null; // Hitung batas waktu bayar = created_at ditambah 1 hari (24 jam)
                $lewat24Jam = $batasBayar ? now()->greaterThanOrEqualTo($batasBayar) : false; // Cek apakah waktu sekarang sudah melewati batas bayar 24 jam

                $isPendingAsli = ($pay === 'pending' || $st === 'belum dibayar') && !in_array($st, $statusFinal, true); // True jika masih pending dan belum masuk status final
                $isAutoCanceled = $isPendingAsli && $lewat24Jam; // True jika masih pending TAPI sudah lewat 24 jam (dianggap batal otomatis)
                $isPending = $isPendingAsli && !$lewat24Jam; // True jika masih pending DAN belum lewat 24 jam (tombol Bayar Sekarang tampil)

                // Menentukan 1 kategori rapi untuk pencocokan filter tab dan badge angka
                if ($isAutoCanceled || $st === 'dibatalkan' || in_array($pay, ['failed', 'expired'], true)) {
                    // Jika batal otomatis, dibatalkan, failed, atau expired
                    $kategori = 'dibatalkan'; // Masukkan ke kategori 'dibatalkan'
                } elseif ($isPending) {
                    // Jika masih pending dan belum lewat 24 jam
                    $kategori = 'belum dibayar'; // Masukkan ke kategori 'belum dibayar'
                } elseif (in_array($st, ['dikirim', 'di gudang', 'sedang diantar'], true)) {
                    // Jika status termasuk tahap pengiriman
                    $kategori = 'dikirim'; // Masukkan ke kategori 'dikirim'
                } elseif ($st === 'pesanan selesai') {
                    // Jika status pesanan sudah selesai
                    $kategori = 'pesanan selesai'; // Masukkan ke kategori 'pesanan selesai'
                } elseif ($st === 'pesanan direturn') {
                    // Jika status pesanan direturn
                    $kategori = 'pesanan direturn'; // Masukkan ke kategori 'pesanan direturn'
                } else {
                    // Selain semua kondisi di atas
                    $kategori = 'sedang dikemas'; // Default masukkan ke kategori 'sedang dikemas'
                } // Penutup blok if-elseif kategori

                if (isset($counts[$kategori])) {
                    // Cek apakah kategori tersebut punya slot di array $counts
                    $counts[$kategori]++; // Tambahkan hitungan badge untuk kategori tersebut sebanyak +1
                } // Penutup blok if tambah counter

                // Menyamakan nama key URL pembayaran (jaga-jaga jika Go mengirim payment_url atau snap_url)
                $p['redirect_url'] = $p['redirect_url'] ?? ($p['payment_url'] ?? ($p['snap_url'] ?? null)); // Ambil URL pembayaran yang tersedia, atau null jika tidak ada
                $p['_kategori'] = $kategori; // Simpan hasil kategori ke item pesanan untuk dipakai filter di bawah
                $p['_is_pending'] = $isPending; // Simpan flag boolean apakah pesanan masih bisa dibayar
                $p['_is_auto_canceled'] = $isAutoCanceled; // Simpan flag boolean apakah pesanan otomatis dibatalkan karena >24 jam
                $p['_batas_bayar'] = $batasBayar; // Simpan objek Carbon batas waktu bayar untuk ditampilkan di Blade

                return $p; // Kembalikan array pesanan yang sudah dinormalisasi
            })
            ->all(); // Ubah hasil Collection Laravel kembali menjadi array PHP biasa

        // Menyaring daftar pesanan sesuai parameter ?status=... yang sedang dipilih user
        if ($status && $status !== 'semua') {
            // Jika user memilih tab tertentu (bukan null dan bukan 'semua')
            $pesanans = array_values(
                array_filter(
                    // Filter array lalu rapikan ulang indeksnya mulai dari 0
                    $semuaPesanan, // Sumber data semua pesanan
                    fn($p) => ($p['_kategori'] ?? '') === $status, // Ambil hanya pesanan yang _kategori-nya sama dengan $status URL
                ),
            ); // Penutup array_values & array_filter
        } else {
            // Jika user berada di tab 'semua' atau tidak ada parameter ?status
            $pesanans = $semuaPesanan; // Tampilkan seluruh pesanan tanpa disaring
        } // Penutup blok if-else filter

        return view('akun.index', [
            // Render views/akun/index.blade.php dengan semua variabel yang dibutuhkan
            'items' => $items, // Data profil user
            'pesanans' => $pesanans, // Daftar pesanan yang sudah difilter sesuai tab aktif
            'allPesanans' => $semuaPesanan, // Seluruh pesanan SEBELUM difilter (penting agar hitungan tidak jadi 0 saat pindah tab)
            'status' => $status, // Status tab aktif saat ini
            'counts' => $counts, // Array hitungan jumlah pesanan per status
            'statusCounts' => $counts, // Alias dari $counts supaya cocok langsung dengan kode di akun/index.blade.php
        ]); // Penutup return view
    } // Penutup method akunn
}
