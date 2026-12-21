@extends('layouts.app')
@section('content')
    <main class="flex-1 shopee-auth-bg flex items-center">
        <div
            class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            {{-- Sisi Kiri: Branding & Ilustrasi (Desktop) --}}
            <div class="hidden lg:flex lg:col-span-6 flex-col items-center text-center text-white reveal">
                <svg class="w-56 h-56 drop-shadow-xl" viewBox="0 0 240 240" fill="none">
                    <circle cx="120" cy="120" r="95" fill="white" fill-opacity="0.14" />
                    <circle cx="120" cy="120" r="70" fill="white" fill-opacity="0.18" />
                    <rect x="68" y="78" width="104" height="96" rx="16" fill="white" />
                    <path d="M94 78C94 60 105 48 120 48C135 48 146 60 146 78" stroke="#EE4D2D" stroke-width="10"
                        stroke-linecap="round" />
                    <circle cx="120" cy="126" r="24" fill="#FFF4F0" />
                    <path d="M110 126.5L117 133.5L131 118.5" stroke="#EE4D2D" stroke-width="5.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <h1 class="text-3xl font-extrabold tracking-tight mt-6">Belanja Lebih Hemat & Aman</h1>
                <p class="text-sm text-white/90 mt-2 max-w-sm leading-relaxed">
                    Akses promo eksklusif, lacak status pengiriman secara langsung, dan checkout lebih cepat dalam satu
                    akun.
                </p>
            </div>

            {{-- Sisi Kanan: Kartu Form Login --}}
            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="reveal w-full max-w-md bg-white rounded-xl shadow-xl p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">Log In</h2>
                        <span
                            class="text-[11px] font-semibold text-shopee bg-shopee-soft border border-orange-200 px-2.5 py-1 rounded-full">Member
                            PasarKita</span>
                    </div>

                    {{-- Laravel: <form action="{{ route('login.post') }}" method="POST"> --}}
                    <form id="loginForm" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                            <input id="email" type="email" name="email" maxlength="80" required
                                placeholder="nama@email.com"
                                class="w-full h-11 px-3.5 rounded-md bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
                             @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required
                                    placeholder="Masukkan password"
                                    class="w-full h-11 pl-3.5 pr-11 rounded-md bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-shopee focus:ring-2 focus:ring-shopee/15 transition">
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

                        <div class="flex items-center justify-between text-xs pt-0.5">
                            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                                <input type="checkbox" class="w-3.5 h-3.5 accent-shopee rounded">
                                <span>Ingat saya</span>
                            </label>
                            <a href="#" class="text-sky-700 hover:underline font-medium">Lupa Password?</a>
                        </div>

                        <button type="submit"
                            class="w-full h-11 rounded-md bg-shopee hover:bg-shopee-dark text-white text-sm font-bold uppercase tracking-wide shadow-sm transition active:scale-[0.98]">
                            Log In
                        </button>
                    </form>

                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center"><span
                                class="w-full border-t border-slate-200"></span></div>
                        <div class="relative flex justify-center"><span
                                class="bg-white px-3 text-[11px] font-medium uppercase text-slate-400">Atau</span></div>
                    </div>

                    <p class="text-center text-xs sm:text-sm text-slate-500">
                        Baru di PasarKita?
                        <a href="{{ route('register') }}" class="font-bold text-shopee hover:underline ml-1">Daftar</a>
                    </p>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach((el, i) => setTimeout(() => el.classList.add('is-visible'),
                i * 70));
            const passInput = document.getElementById('password');
            document.getElementById('togglePass').addEventListener('click', () => {
                passInput.type = passInput.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
@endsection
