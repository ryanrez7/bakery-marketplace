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

        $menu = Menu::with('toko')->findOrFail($request->produk_id); //mengambil data produk dan relasi
        $qty = (int) $request->jumlah;

        // mengecek ketersediaan stok
        if ($menu->stok <= 0) { //tdk bs ditambhkan
            return back()->with('error', 'Stok produk sedang habis.');
        }

        if ($qty > $menu->stok) { //ditolak
            return back()->with('error', 'Jumlah melebihi sisa stok (' . $menu->stok . ').');
        }

        $cart = session()->get('cart', []); //data yang sdh tersimpan

        // memeriksa apaakh produk ada di kernjang, kalo ada jmlhny ditambh
        if (isset($cart[$menu->id])) {
            $newQty = min($cart[$menu->id]['jumlah'] + $qty, (int) $menu->stok);
            $cart[$menu->id]['jumlah'] = $newQty; //memastikan tdk melebihi stok
        } else { // jika produk belum ada di keranjang
            $cart[$menu->id] = [ //disimpan di array berupa identitas produk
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

        // menyimpan data keranjang ke session
        session()->put('cart', $cart);

        //diarahkan ke halaman keranjang
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id) //mengubah jumlah produk di keranjang
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) { //memastikan produk ada di keranjang
            return redirect()->route('cart.index');
        }

        // menambah jumlah produk
        if ($request->action === 'increase') {
            if ($cart[$id]['jumlah'] < $cart[$id]['stok']) {
                $cart[$id]['jumlah']++;
            } else {

                return redirect()->route('cart.index')->with('error', 'Sudah mencapai batas stok produk.');
            }
        } elseif ($request->action === 'decrease') { //mwngurangi jumlah produk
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

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
// $item = array_sum(array_column($cart, 'jumlah'));