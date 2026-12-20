<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    private function availableMenus()
    {
        return DB::table('menu as m')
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
                'm.created_at',
                't.id as toko_id',
                't.nama_toko',
                't.kategori',
                't.alamat'
            )
            ->selectSub(function ($query) {
                $query->from('detail_transaksi as d')
                    ->join('transaksi as tr', 'tr.id', '=', 'd.transaksi_id')
                    ->whereColumn('d.menu_id', 'm.id')
                    ->where('tr.status', 'Diterima')
                    ->selectRaw('COALESCE(SUM(d.jumlah), 0)');
            }, 'total_terjual');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $sort = $request->input('sort', 'terbaru');
        $category = $request->input('kategori', '');

        $allowedSorts = [
            'terbaru',
            'terlama',
            'terlaris',
            'termahal',
            'termurah',
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'terbaru';
        }

        $categories = DB::table('menu as m')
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
            ->whereNotNull('t.kategori')
            ->where('t.kategori', '<>', '')
            ->distinct()
            ->orderBy('t.kategori')
            ->pluck('t.kategori');

        $query = $this->availableMenus()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('m.nama_menu', 'like', "%{$search}%")
                        ->orWhere('t.nama_toko', 'like', "%{$search}%")
                        ->orWhere('m.deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('t.kategori', $category);
            });

        switch ($sort) {
            case 'terlama':
                $query->orderBy('m.created_at');
                break;

            case 'terlaris':
                $query->orderByDesc('total_terjual')
                    ->orderByDesc('m.created_at');
                break;

            case 'termahal':
                $query->orderByDesc('m.harga');
                break;

            case 'termurah':
                $query->orderBy('m.harga');
                break;

            default:
                $query->orderByDesc('m.created_at');
                break;
        }

        $menus = $query
            ->orderByDesc('m.id')
            ->paginate(12)
            ->withQueryString();

        return view('user::menus', compact(
            'menus',
            'search',
            'sort',
            'categories',
            'category'
        ));
    }

    public function show($id)
    {
        $menu = $this->availableMenus()
            ->where('m.id', $id)
            ->first();

        if (!$menu) {
            abort(404, 'Produk tidak ditemukan atau sedang tidak tersedia.');
        }

        return view('user::menu-detail', compact('menu'));
    }
}