<?php

namespace App\Providers;

use App\Models\ArmadaKendaraan;
use App\Models\User;
use App\Policies\ArmadaKendaraanPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('manage-bengkel', fn (User $user) => $user->hasRole('admin', 'manager'));
        Gate::define('manage-users', fn (User $user) => $user->hasRole('admin'));
        Gate::policy(ArmadaKendaraan::class, ArmadaKendaraanPolicy::class);
        Gate::define('tambah-kendaraan', fn (User $user) => $user->hasRole('admin', 'manager', 'petugas'));
        Gate::define('tambah-paket', fn (User $user) => $user->hasRole('admin'));
    }
}