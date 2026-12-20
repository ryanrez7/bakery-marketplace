<?php

namespace App\Modules\Outlet;

use App\Modules\Outlet\Http\Middleware\EnsureOutletHasBakery;
use App\Modules\ModuleServiceProvider;
use Illuminate\Support\Facades\Route;

final class OutletServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'outlet';
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/outlet.php', 'outlet');
    }

    public function boot(): void
    {
        // Alias harus terdaftar sebelum rute dimuat oleh parent::boot().
        Route::aliasMiddleware('outlet.bakery', EnsureOutletHasBakery::class);

        parent::boot();

        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
    }
}