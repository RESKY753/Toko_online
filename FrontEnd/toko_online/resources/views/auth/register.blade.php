@extends('layouts.app')
@section('content')
    {{-- Konten Split Screen Orange khas Shopee --}}
    <main class="flex-1 shopee-auth-bg flex items-center">
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            {{-- Sisi Kiri Branding --}}
            <div class="hidden lg:flex lg:col-span-5 flex-col items-center text-center text-white reveal">
                <svg class="w-52 h-52 drop-shadow-xl" viewBox="0 0 240 240" fill="none">
                    <circle cx="120" cy="120" r="95" fill="white" fill-opacity="0.14" />
                    <circle cx="120" cy="120" r="68" fill="white" fill-opacity="0.18" />
                    <rect x="66" y="76" width="108" height="98" rx="16" fill="white" />
                    <path d="M92 76C92 58 104 46 120 46C136 46 148 58 148 76" stroke="#EE4D2D" stroke-width="10"
                        stroke-linecap="round" />
                    <path d="M120 108V144M102 126H138" stroke="#EE4D2D" stroke-width="8" stroke-linecap="round" />
                </svg>
                <h1 class="text-3xl font-extrabold tracking-tight mt-5">Gabung Jadi Member</h1>
                <p class="text-sm text-white/90 mt-2 max-w-xs leading-relaxed">
                    Daftar gratis dalam 1 menit dan nikmati voucher gratis ongkir khusus pengguna baru.
                </p>
            </div>

            {{-- Sisi Kanan: Form Register Lengkap (Persis ERD users kamu) --}}
            <div class="lg:col-span-7 flex justify-center lg:justify-end">
                <div class="reveal w-full max-w-xl bg-white rounded-xl shadow-xl p-6 sm:p-8">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-slate-900">Buat Akun Baru</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Lengkapi data diri berikut untuk mulai belanja
                            di PasarKita.</p>
                    </div>

                    {{-- Laravel: <form action="{{ route('register.post') }}" method="POST"> --}}
                        {{-- Sesuai ERD tabel users: username, email, password, no_hp, alamat, jenis_kelamin --}}
                        <form action="#" method="POST" class="space-y-4">
                            {{-- @csrf --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="username"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                                    <input id="username" type="text" name="username" maxlength="40" required
                                        placeholder="Budi Santoso"
                                        class="w-full h-11 px-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                </div>
                                <div>
                                    <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">No.
                                        HP</label>
                                    <input id="no_hp" type="tel" name="no_hp" maxlength="15" required
                                        placeholder="081234567890"
                                        class="w-full h-11 px-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="email"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                                    <input id="email" type="email" name="email" maxlength="80" required
                                        placeholder="nama@email.com"
                                        class="w-full h-11 px-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                </div>
                                <div>
                                    <label for="jenis_kelamin"
                                        class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
                                    <select id="jenis_kelamin" name="jenis_kelamin" required
                                        class="w-full h-11 px-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="password"
                                    class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" required
                                        placeholder="Minimal 8 karakter"
                                        class="w-full h-11 pl-3.5 pr-11 rounded-md bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                                    <button type="button" id="togglePass" aria-label="Tampilkan password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat
                                    Lengkap</label>
                                <textarea id="alamat" name="alamat" rows="2" required
                                    placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos"
                                    class="w-full p-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition resize-none"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full h-11 mt-1 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold uppercase tracking-wide shadow-sm transition active:scale-[0.98]">
                                Daftar Sekarang
                            </button>
                        </form>

                        <p class="mt-6 text-center text-xs sm:text-sm text-slate-500">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-bold text-shopee hover:underline ml-1">Log In</a>
                        </p>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'), i * 70));
            const passInput = document.getElementById('password');
            document.getElementById('togglePass').addEventListener('click', () => {
                passInput.type = passInput.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
@endsection