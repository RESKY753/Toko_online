<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class Pesanancontroller extends Controller
{
    function index($id){
          // Menggabungkan ID dari URL ke endpoint /produks/{id} di Go (tanda titik '.' di PHP untuk gabung string)
        $res = Http::get(config('services.go_api.url') . '/produks/' . $id);

        // Kalau produk tidak ditemukan atau request error, tampilkan halaman 404 bawaan Laravel
        if ($res->failed()) {
            abort(404, 'Produk tidak ditemukan.');
        }

        // Ambil produk 1 produk dari response JSON Go
        $produk = $res->json('produk') ?? $res->json();

        // Kirim variabel $produk ke resources/views/produk/show.blade.php
        return view('pesanan.checkout', compact('produk'));
    }
}
