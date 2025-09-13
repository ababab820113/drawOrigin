<?php

namespace App\Providers;

use App\Models\Order\OrderTemp;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $cartItems = collect();

            if (session()->has("memberId")) {
                $cartItems = OrderTemp::where("memberId", session("memberId"))->get();
            } else {
                $cartItems = OrderTemp::where("sessionId", session()->getId())->get();
            }

            $cartCount = $cartItems->sum("qty"); // ✅ 統一來源

            $view->with([
                "cartItems" => $cartItems,
                "cartCount" => $cartCount
            ]);
        });
    }
}
