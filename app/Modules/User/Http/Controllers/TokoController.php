<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $tokos = DB::table('toko as t')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('menu as m')
                    ->join('products as p', 'p.menu_id', '=', 'm.id')
                    ->whereColumn('m.toko_id', 't.id')
                    ->whereColumn('p.bakery_id', 'b.id')
                    ->where('m.status', 'Tersedia')
                    ->where('p.is_available', 1);
            })
            ->when($search, function ($query, $search) {
                $query->where('t.nama_toko', 'like', "%{$search}%");
            })
            ->select(
                't.id',
                't.nama_toko',
                't.kategori',
                't.alamat',
                't.no_telepon',
                't.status',
                'b.name as bakery_name'
            )
            ->selectSub(function ($query) {
                $query->from('menu as m')
                    ->join('products as p', 'p.menu_id', '=', 'm.id')
                    ->whereColumn('m.toko_id', 't.id')
                    ->whereColumn('p.bakery_id', 't.bakery_id')
                    ->where('m.status', 'Tersedia')
                    ->where('p.is_available', 1)
                    ->selectRaw('COUNT(*)');
            }, 'jumlah_menu')
            ->orderBy('t.nama_toko')
            ->paginate(12)
            ->withQueryString();

        return view('user::toko', compact('tokos', 'search'));
    }

    public function show($id)
    {
        $toko = DB::table('toko as t')
            ->join('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->where('t.id', $id)
            ->where('t.status', 'Aktif')
            ->where('b.is_active', 1)
            ->select(
                't.id',
                't.nama_toko',
                't.kategori',
                't.alamat',
                't.no_telepon',
                't.status',
                't.bakery_id',
                'b.name as bakery_name',
                'b.phone as bakery_phone',
                'b.address as bakery_address',
                'b.pickup_notes'
            )
            ->firstOrFail();

        $menus = DB::table('menu as m')
            ->join('products as p', 'p.menu_id', '=', 'm.id')
            ->where('m.toko_id', $toko->id)
            ->where('p.bakery_id', $toko->bakery_id)
            ->where('m.status', 'Tersedia')
            ->where('p.is_available', 1)
            ->select(
                'm.id',
                'm.nama_menu',
                'm.deskripsi',
                'm.harga',
                'm.foto'
            )
            ->orderBy('m.nama_menu')
            ->get();

        return view('user::toko-detail', compact('toko', 'menus'));
    }
}