<?php

namespace App\Http\Controllers;

// Request dipakai untuk membaca & memvalidasi input dari form HTML
use Illuminate\Http\Request;
// Http facade dipakai untuk menembak endpoint API Go (mirip fungsi fetch/curl)
use Illuminate\Support\Facades\Http;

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
}