<?php

namespace App\Providers;

use App\Models\DuAn;
use App\Models\CongViec;
use App\Policies\DuAnPolicy;
use App\Policies\CongViecPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\NguoiDung;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        DuAn::class => DuAnPolicy::class,
        CongViec::class => CongViecPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // THÊM ĐỊNH NGHĨA GATE DƯỚI ĐÂY
        Gate::define('create-project', function (NguoiDung $user) {
            // Chỉ Admin mới có quyền tạo dự án
            return $user->la_admin;
        });
    }
}