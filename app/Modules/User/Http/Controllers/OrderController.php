<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id', '=', 'd.pesanan_id')
            ->join('produk as pr', 'pr.id', '=', 'd.produk_id')
            ->join('toko as t', 't.id', '=', 'p.toko_id')
            ->where('p.pelanggan_id', auth()->id())
            ->when($request->status, fn ($q, $status) => $q->where('p.status_pembayaran', $status))
            ->orderByDesc('p.created_at')
            ->select(
                'd.jumlah',
                'd.harga_satuan',
                'pr.nama_produk',
                'pr.gambar',
                't.nama_toko',
                't.alamat'
            )
            ->get();

        return view('user::pesanan', compact('orders'));
    }
}