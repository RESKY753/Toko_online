<?php

// Menentukan lokasi/namespace file ini sesuai struktur folder Laravel
namespace App\Http\Middleware;

// Mengimpor class Closure (mewakili proses request berikutnya)
use Closure;
// Mengimpor class Request untuk membaca data request & session
use Illuminate\Http\Request;
// Mengimpor class Response sebagai tipe data balikan fungsi handle
use Symfony\Component\HttpFoundation\Response;

// Middleware ini bertugas jadi "satpam" sebelum user masuk ke halaman yang wajib login
class CekToken
{
    // Method handle otomatis dijalankan Laravel setiap request melewati middleware ini
    public function handle(Request $request, Closure $next): Response
    {
        // Mengecek apakah di session belum ada key 'token' (tanda user belum login)
        if (!session()->has('token')) {
            // Kalau belum punya token, lempar ke halaman login sambil membawa pesan error sementara (flash message)
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Kalau token ada, izinkan request lanjut ke controller tujuan
        return $next($request);
    }
}