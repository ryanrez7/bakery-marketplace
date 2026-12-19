<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tokos = Toko::where('status', 'aktif')
            ->withCount([
                'menus as menus_count' => function ($query) {
                    $query->where('stok', '>', 0);
                }
            ])
            ->when($search, function ($query, $search) {
                $query->where('nama_toko', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('user::toko', compact('tokos', 'search'));
    }

    public function show($id)
    {
        $toko = Toko::where('status', 'aktif')
            ->withCount([
                'menus as menus_count' => function ($query) {
                    $query->where('stok', '>', 0);
                }
            ])
            ->with([
                'menus' => function ($query) {
                    $query->where('stok', '>', 0);
                }
            ])
            ->findOrFail($id);

        return view('user::detail-toko', compact('toko'));
    }
}