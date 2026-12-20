<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('menu')
            ->join('toko', 'menu.toko_id', '=', 'toko.id')
            ->where('menu.status', 'Tersedia')
            ->select(
                'menu.id',
                'menu.nama_menu as name',
                'menu.harga as price',
                'menu.foto as image',
                'toko.nama_toko as store_name'
            );

        // Pencarian nama menu atau nama toko.
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('menu.nama_menu', 'like', "%{$keyword}%")
                    ->orWhere('toko.nama_toko', 'like', "%{$keyword}%");
            });
        }

        $menus = $query
            ->orderByDesc('menu.created_at')
            ->limit(4)
            ->get();

        foreach ($menus as $menu) {
            $menu->store = (object) [
                'name' => $menu->store_name,
            ];
        }

        $stores = DB::table('toko')
            ->where('status', 'Aktif')
            ->select('id', 'nama_toko as name')
            ->limit(4)
            ->get();

        return view('user::dashboard', compact('menus', 'stores'));
    }
}
