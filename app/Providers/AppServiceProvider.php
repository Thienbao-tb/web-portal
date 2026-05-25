<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerOrder;
use App\Models\ErpOrder;
use App\Observers\CustomerOrderObserver;
use App\Observers\ErpOrderObserver;
use Illuminate\Support\Facades\Log;
use PgSql\Lob;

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
        // Đăng ký Observers
        CustomerOrder::observe(CustomerOrderObserver::class);
        ErpOrder::observe(ErpOrderObserver::class);

        // Share cart count với tất cả views
        View::composer('*', function ($view) {
            $user = Auth::user();
            // dd($user->id);

            if ($user) {
                $userId = $user->id;
                $cartCount = DB::table('cart_items')
                    ->join('carts', 'cart_items.cart_id', '=', 'carts.id')
                    ->where('carts.customer_id', $userId)
                    ->where('carts.status', 'active')
                    ->count();

                session()->put('cart_count', $cartCount);
            } else {
                $cartCount = 0;
            }



            $view->with('cartCount', $cartCount);
        });
    }
}
