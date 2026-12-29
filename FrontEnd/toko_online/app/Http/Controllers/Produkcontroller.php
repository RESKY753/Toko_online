<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ProdukController extends Controller
{
    // Menampilkan daftar semua produk di beranda (GET /)
    public function index()
    {
        // Kirim GET request ke endpoint publik /produks di Go (tidak perlu token)
        $res = Http::get(config('services.go_api.url') . '/produks');

        // Operator ternary (kondisi ? benar : salah):
        // Kalau request sukses, ambil isi key 'produk'; kalau tidak dibungkus 'produk', ambil JSON utuhnya; kalau gagal/kosong, pakai array kosong []
        $produks = $res->successful() ? ($res->json('produk') ?? $res->json() ?? []) : [];


        // compact('produks') mengubah variabel menjadi array ['produks' => $produks] lalu dikirim ke home.blade.php
        return view('home', compact('produks'));
    }
    public function indexSeller()
    {
        // Kirim GET request ke endpoint publik /produks di Go (tidak perlu token)
        $res = Http::get(config('services.go_api.url') . '/produks');

        // Operator ternary (kondisi ? benar : salah):
        // Kalau request sukses, ambil isi key 'produk'; kalau tidak dibungkus 'produk', ambil JSON utuhnya; kalau gagal/kosong, pakai array kosong []
        $produks = $res->successful() ? ($res->json('produk') ?? $res->json() ?? []) : [];


        // compact('produks') mengubah variabel menjadi array ['produks' => $produks] lalu dikirim ke home.blade.php
        return view('seller.dashboard', compact('produks'));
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

    function create(){
        return view('seller.produk.create');
    }
}