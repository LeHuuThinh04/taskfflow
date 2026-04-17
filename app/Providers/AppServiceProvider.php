<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; 
use App\Models\NguoiDung;            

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
        // Định nghĩa quyền "create-project": Chỉ trả về true nếu la_admin = 1
        Gate::define('create-project', function (NguoiDung $user) {
            return (bool) $user->la_admin;
        });
    }
}