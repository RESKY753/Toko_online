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
            'email'    => 'required|email', // Wajib diisi dan format harus email
            'password' => 'required',       // Wajib diisi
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
            'user'  => $res->json('user'),  // Dipakai di Blade (misal menampilkan username di navbar)
        ]);

        // Arahkan user ke halaman beranda/katalog setelah login sukses
        return redirect()->route('home');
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
            'username'      => 'required|max:40',              // Wajib, maks 40 karakter
            'email'         => 'required|email|max:80',        // Wajib, email valid, maks 80 karakter
            'password'      => 'required|min:6',               // Wajib, min 6 karakter
            'no_hp'         => 'required|max:15',              // Wajib, maks 15 karakter (string)
            'alamat'        => 'required',                     // Wajib diisi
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
public function akun(Request $request) // Tambahkan Request $request untuk menangkap ?status=... dari URL
{
    // Membuat objek baru dari KeranjangController supaya kita bisa meminjam method helper-nya (menujulogin, apipublic, baseUrlpub)
    $Keranjangcontroller = new KeranjangController();

    // Mengambil token JWT yang sebelumnya disimpan di session saat user berhasil login
    $token = session('token');



    // Mengecek apakah token bukan teks (!is_string) atau kosong (''); jika ya, user dianggap belum login
    if (!is_string($token) || $token === '') {
        // Redirect ke halaman login
        return $Keranjangcontroller->menujulogin('Silakan login terlebih dahulu.', true);
    }

    // Ambil filter status dari URL (contoh: /akun?status=dikemas)
    $status = $request->query('status');
    // Siapkan parameter query untuk dikirim ke Go; jika kosong atau 'semua', biarkan array kosong
    $params = ($status && $status !== 'semua') ? ['status' => $status] : [];

    // Membungkus request HTTP dengan try-catch agar Laravel tidak error 500 jika server Go mati atau timeout
    try {
        // API 1: Ambil data profil user yang sedang login
        $res = $Keranjangcontroller->apipublic($token)->get($Keranjangcontroller->baseUrlpub() . '/usersbyid');

        // API 2: Ambil daftar pesanan user (otomatis membawa ?status=... jika ada filter)
        // Catatan: sesuaikan '/pesanans' atau '/pesanan' dengan route di Go kamu
        $resPesanan = $Keranjangcontroller->apipublic($token)->get($Keranjangcontroller->baseUrlpub() . '/pesanans', $params);
    } catch (ConnectionException $e) {
        // Menitipkan pesan error sementara khusus untuk tampilan halaman ini saja
        session()->now('error', 'Server API sedang tidak bisa dihubungi.');
        // Tetap merender view Akun.index dengan data kosong agar tidak crash saat ditampilkan di Blade
        return view('Akun.index', ['items' => [], 'pesanan' => [], 'status' => $status]);
    }

    // Mengecek apakah salah satu API membalas status HTTP 401 (Unauthorized / token kedaluwarsa)
    if ($res->status() === 401 || $resPesanan->status() === 401) {
        return $Keranjangcontroller->menujulogin('Sesi kamu sudah habis, silakan login ulang.', true);
    }

    // Proses hasil API 1 (Profil User)
    if ($res->failed()) {
        session()->now('error', $res->json('message') ?? 'Gagal memuat informasi akun.');
        $items = [];
    } else {
        $items = $res->json('user') ?? [];
    }

    // Proses hasil API 2 (Daftar Pesanan)
    if ($resPesanan->failed()) {
        $pesanans = [];
    } else {
        // Ambil isi key 'pesanan' dari JSON balasan Go; jika null ubah jadi array kosong []
        $pesanans = $resPesanan->json('pesanan') ?? [];
    }

    // Menampilkan view Akun/index.blade.php sambil mengirim $items (profil), $pesanans (daftar pesanan), dan $status
    return view('akun.index', compact('items', 'pesanans', 'status'));
}
}