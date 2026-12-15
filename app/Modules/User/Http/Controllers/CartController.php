<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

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
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $menu = Menu::with('toko')->findOrFail($request->produk_id);
        $qty = (int) $request->jumlah;

        if ($menu->stok <= 0) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        if ($qty > $menu->stok) {
            return back()->with('error', 'Jumlah melebihi sisa stok (' . $menu->stok . ').');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $newQty = min($cart[$menu->id]['jumlah'] + $qty, (int) $menu->stok);
            $cart[$menu->id]['jumlah'] = $newQty;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'toko_id' => $menu->toko_id,
                'nama_produk' => $menu->nama_produk,
                'nama_toko' => $menu->toko->nama_toko ?? null,
                'harga' => (float) $menu->harga,
                'stok' => (int) $menu->stok,
                'image' => $menu->image ?? null,
                'jumlah' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // UPDATE: tambah/kurangi jumlah item di keranjang
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->route('cart.index');
        }

        if ($request->action === 'increase') {
            if ($cart[$id]['jumlah'] < $cart[$id]['stok']) {
                $cart[$id]['jumlah']++;
            } else {
                return redirect()->route('cart.index')->with('error', 'Sudah mencapai batas stok produk.');
            }
        } elseif ($request->action === 'decrease') {
            if ($cart[$id]['jumlah'] > 1) {
                $cart[$id]['jumlah']--;
            } else {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // DELETE: hapus satu item dari keranjang
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}