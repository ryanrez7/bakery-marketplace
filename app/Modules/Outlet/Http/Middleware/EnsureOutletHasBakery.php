<?php

namespace App\Modules\Outlet\Http\Middleware;

use App\Modules\Outlet\Models\Bakery;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOutletHasBakery
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->bakery_id, 403, 'Akun Anda belum ditautkan ke toko mana pun.');

        abort_unless(
            Bakery::query()->whereKey($user->bakery_id)->where('is_active', true)->exists(),
            403,
            'Toko Anda tidak aktif. Hubungi admin.'
        );

        return $next($request);
    }
}