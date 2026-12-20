<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PublicHomeController extends Controller
{
    public function __invoke()
    {
        $menus = DB::table('menu as m')
            ->join('toko as t', 't.id', '=', 'm.toko_id')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->join('products as p', function ($join) {
                $join->on('p.menu_id', '=', 'm.id')
                    ->on('p.bakery_id', '=', 'b.id');
            })
            ->where('m.status', 'Tersedia')
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->where('p.is_available', 1)
            ->select(
                'm.id',
                'm.nama_menu',
                'm.deskripsi',
                'm.harga',
                'm.foto',
                't.id as toko_id',
                't.nama_toko'
            )
            ->orderByDesc('m.created_at')
            ->limit(8)
            ->get();

        $stores = DB::table('toko as t')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('menu as m')
                    ->join('products as p', 'p.menu_id', '=', 'm.id')
                    ->whereColumn('m.toko_id', 't.id')
                    ->whereColumn('p.bakery_id', 'b.id')
                    ->where('m.status', 'Tersedia')
                    ->where('p.is_available', 1);
            })
            ->select(
                't.id',
                't.nama_toko',
                't.kategori',
                't.alamat'
            )
            ->selectSub(
                DB::table('menu as m')
                    ->join('products as p', 'p.menu_id', '=', 'm.id')
                    ->whereColumn('m.toko_id', 't.id')
                    ->whereColumn('p.bakery_id', 't.bakery_id')
                    ->where('m.status', 'Tersedia')
                    ->where('p.is_available', 1)
                    ->selectRaw('COUNT(*)'),
                'jumlah_menu'
            )
            ->orderBy('t.nama_toko')
            ->limit(6)
            ->get();

        $totalToko = DB::table('toko as t')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->count();

        $totalMenu = DB::table('menu as m')
            ->join('toko as t', 't.id', '=', 'm.toko_id')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->join('products as p', function ($join) {
                $join->on('p.menu_id', '=', 'm.id')
                    ->on('p.bakery_id', '=', 'b.id');
            })
            ->where('m.status', 'Tersedia')
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->where('p.is_available', 1)
            ->count();

        return view('welcome', compact(
            'menus',
            'stores',
            'totalToko',
            'totalMenu'
        ));
    }
}