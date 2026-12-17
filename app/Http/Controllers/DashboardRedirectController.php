<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user?->isOutlet()) {
            return redirect()->route('outlet.dashboard');
        }

        // konsumen biasa: arahkan ke dashboard user
        return redirect()->route('user.dashboard');
    }
}