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
        View::composer('layouts.app', function ($view) {
            $cartCount = 0;
            $token = session('token');

            // Jangan tembak /api/count jika belum login atau yang login adalah admin/seller
            if ($token && session('role') !== 'admin') {
                try {
                    $response = Http::withToken($token)
                        ->timeout(3)
                        ->get('http://localhost:8080/api/count');

                    if ($response->successful()) {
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
