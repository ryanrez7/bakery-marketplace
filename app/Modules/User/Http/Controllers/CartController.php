<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('user::cart', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|integer|exists:menu,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $menu = DB::table('menu')
            ->join('toko', 'menu.toko_id', '=', 'toko.id')
            ->where('menu.id', $request->produk_id)
            ->select(
                'menu.id',
                'menu.toko_id',
                'menu.nama_menu',
                'menu.harga',
                'menu.foto',
                'menu.status',
                'toko.nama_toko'
            )
            ->first();

        if (!$menu || $menu->status !== 'Tersedia') {
            return back()->with('error', 'Menu sedang tidak tersedia.');
        }

        $qty = (int) $request->jumlah;
        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['jumlah'] += $qty;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'toko_id' => $menu->toko_id,
                'nama_produk' => $menu->nama_menu,
                'nama_toko' => $menu->nama_toko,
                'harga' => (float) $menu->harga,
                'image' => $menu->foto,
                'jumlah' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->route('cart.index');
        }

        if ($request->action === 'increase') {
            $menu = DB::table('menu')
                ->where('id', $id)
                ->where('status', 'Tersedia')
                ->exists();

            if (!$menu) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', 'Menu sudah tidak tersedia.');
            }

            $cart[$id]['jumlah']++;
        } else {
            if ($cart[$id]['jumlah'] > 1) {
                $cart[$id]['jumlah']--;
            } else {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item dihapus dari keranjang.');
    }
}
