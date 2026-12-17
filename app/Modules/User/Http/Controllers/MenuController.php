<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    

    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'terbaru');

        $menus = Menu::with('toko')
            ->withSum([
                'detailPesanan as total_terjual' => function ($query) {
                    $query->whereHas('pesanan', function ($q) {
                        $q->where('status_pembayaran', 'paid');
                    });
                }
            ], 'jumlah')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                        ->orWhereHas('toko', function ($toko) use ($search) {
                            $toko->where('nama_toko', 'like', "%{$search}%");
                        });
                });
            })
            ->when($sort === 'terbaru', function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->when($sort === 'terlama', function ($query) {
                $query->orderBy('created_at', 'asc');
            })
            ->when($sort === 'terlaris', function ($query) {
                $query->orderByDesc('total_terjual');
            })
            ->when($sort === 'termahal', function ($query) {
                $query->orderBy('harga', 'desc');
            })
            ->when($sort === 'termurah', function ($query) {
                $query->orderBy('harga', 'asc');
            }) 
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('user::menus', compact('menus', 'search', 'sort'));
    }

   public function show($id)
   {
    $menu = Menu::with('toko')->findOrFail($id);

    return view('user::menu-detail', compact('menu'));
   }
}