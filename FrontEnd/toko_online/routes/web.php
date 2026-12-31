<?php

// Mengimpor semua class controller & middleware yang dipakai di file route ini
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\Pesanancontroller;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Usercontroller;
use App\Http\Middleware\CekToken;
use Illuminate\Support\Facades\Route;

// ===== ROUTE PUBLIK (bebas diakses walau belum login) =====
// Saat buka '/', jalankan method index() di ProdukController; name('home') dipakai untuk memanggil route('home')
Route::get('/', [ProdukController::class, 'index'])->name('home');
// {id} adalah parameter dinamis yang otomatis dikirim ke parameter $id pada method show($id)
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::get('/dashboard', [ProdukController::class, 'indexSeller'])->name('indexSeller');
Route::get('/arsip', [ProdukController::class, 'arsipProduk'])->name('produkArsip');
Route::get('/create', [ProdukController::class, 'create'])->name('produkCreate');
Route::post('/store', [ProdukController::class, 'store'])->name('produkStore');
Route::put('/delete/{id}', [ProdukController::class, 'Delete'])->name('produkDelete');
Route::put('/pulihkan/{id}', [ProdukController::class, 'pulihkan'])->name('produkPulihkan');

// Menampilkan halaman form login & memproses submit login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// Menampilkan halaman form register & memproses submit register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ===== ROUTE PRIVAT (dijaga middleware CekToken, wajib punya session 'token') =====
Route::middleware(CekToken::class)->group(function () {
    // Logout memakai POST (bukan GET) agar aman dari logout tidak sengaja oleh link/prefetch
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun', [AuthController::class, 'Akun'])->name('akun.index');
    Route::put('/akun', [Usercontroller::class, 'update'])->name('akun.update');
    Route::put('/akun/password', [Usercontroller::class, 'updatepassword'])->name('akun.password');

    // Semua route keranjang yang otomatis dilewatkan ke CekToken sebelum masuk ke KeranjangController
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::put('/keranjang', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/pesanan', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{id}', [Pesanancontroller::class, 'pesanan'])->name('pesanan.index');
    Route::post('/pesanans', [PesananController::class, 'store'])->name('pesanans.store');
    Route::put('/pesanans/{orderId}/status', [Pesanancontroller::class, 'updateStatus'])->name('pesanans.status');
    
});