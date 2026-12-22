<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Setiap kali layouts.app dirender, otomatis isi variabel $cartCount
        View::composer('layouts.app', function ($view) {
            $cartCount = 0;

            // Sesuaikan nama key session token JWT milikmu (mis. 'token' atau 'jwt_token')
            $token = session('token');

            if ($token) {
                try {
                    $response = Http::withToken($token)
                        ->timeout(3)
                        ->get('http://localhost:8080/api/count'); // sesuaikan URL endpoint Go

                    if ($response->successful()) {
                        // Ambil angka 'total' saja (bukan seluruh array JSON) biar tidak kena error htmlspecialchars()
                        $cartCount = (int) $response->json('total', 0);
                    }
                } catch (\Throwable $e) {
                    $cartCount = 0;
                }
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
