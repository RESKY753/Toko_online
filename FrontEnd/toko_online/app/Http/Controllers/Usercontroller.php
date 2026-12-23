<?php

namespace App\Http\Controllers;

use GuzzleHttp\Exception\ConnectException;
use Illuminate\Http\Request;


class Usercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request)
    {
        $keranjang = new KeranjangController();
        $token = session('token');

        if (!is_string($token) || $token === '') {
            return $keranjang->menujulogin('Silakan login terlebih dahulu.');
        }

        // 1. Validasi data profil (gunakan 'sometimes' kalau kamu kirim per-form: profil saja / alamat saja)
        $data = $request->validate([
            'username' => 'sometimes|required|string|max:40',
            'email' => 'sometimes|required|email|max:80',
            'no_hp' => 'sometimes|required|string|max:15',
            'jenis_kelamin' => 'sometimes|required|in:Laki-laki,Perempuan',
            'alamat' => 'sometimes|required|string',
        ]);

        // 2. Kirim PUT JSON ke apipublic Go (endpoint contoh: /users/me atau /users sesuai route Go kamu)
        try {
            $res = $keranjang->apipublic($token)->put($keranjang->baseUrlpub() . '/users', $data);
        } catch (ConnectException $e) {
            return back()->with('error', 'Server apipublic sedang tidak bisa dihubungi.');
        }

        // 3. Jika token expired / tidak valid di Go
        if ($res->status() === 401) {
            return $keranjang->menujulogin('Sesi kamu sudah habis, silakan login ulang.');
        }

        // 4. Jika Go menolak (misal email sudah dipakai user lain / 409 atau 400)
        if ($res->failed()) {
            return back()
                ->withInput()
                ->with('error', $res->json('message') ?? 'Gagal memperbarui profil.');
        }

        // 5. Sukses
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        // Memanggil helper dari KeranjangController (baseUrlpub, api header Bearer token, dan redirect menujulogin)
        $keranjang = new KeranjangController();
        // Ambil token JWT yang disimpan di session saat user login
        $token = session('token');

        // Kalau token tidak ada atau kosong, paksa user kembali ke halaman login
        if (!is_string($token) || $token === '') {
            return $keranjang->menujulogin('Silakan login terlebih dahulu.');
        }

        // 1. Validasi input dari form ubah password di Blade
        $data = $request->validate(
            [
                // Password lama wajib diisi dan berupa teks
                'current_password' => 'required|string',
                // Password baru wajib diisi, minimal 8 karakter, dan otomatis dicocokkan dengan input 'password_confirmation'
                'password' => 'required|string|min:8|confirmed',
            ],
            [
                // Pesan error custom dalam Bahasa Indonesia agar lebih ramah dibaca user
                'current_password.required' => 'Password saat ini wajib diisi.',
                'password.min' => 'Password baru minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ],
        );

        // 2. Kirim request PUT JSON ke endpoint /users/password di server Go
        try {
            $res = $keranjang->apipublic($token)->put($keranjang->baseUrlpub() . '/users/password', [
                // Dikirim untuk dicocokkan dengan hash bcrypt password lama di database Go
                'current_password' => $data['current_password'],
                // Dikirim untuk di-hash ulang dengan bcrypt lalu disimpan di Go
                'password' => $data['password'],
                // Note: 'password_confirmation' tidak perlu dikirim karena sudah selesai divalidasi di Laravel
            ]);
        } catch (ConnectException $e) {
            // Tangani error jika server Go sedang mati, belum dijalankan, atau timeout
            return back()->with('error', 'Server API sedang tidak bisa dihubungi.');
        }

        // 3. Jika Go membalas 401 (token JWT expired/tidak valid), hapus session dan arahkan ke halaman login
        if ($res->status() === 401) {
            return $keranjang->menujulogin('Sesi kamu sudah habis, silakan login ulang.');
        }

        // 4. Jika Go membalas error 4xx/5xx (misal password lama salah / 400), tampilkan pesan error dari Go
        if ($res->failed()) {
            return back()->with('error', $res->json('message') ?? 'Gagal mengubah password.');
        }

        // 5. Jika sukses (200 OK), kembali ke halaman Akun sambil membawa pesan sukses
        return back()->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
