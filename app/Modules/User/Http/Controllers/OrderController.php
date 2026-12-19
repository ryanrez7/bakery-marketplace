<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id', '=', 'd.pesanan_id')
            ->join('produk as pr', 'pr.id', '=', 'd.produk_id')
            ->join('toko as t', 't.id', '=', 'p.toko_id')
            ->leftJoin('voucher as v', 'v.pesanan_id', '=', 'p.id')
            ->where('p.pelanggan_id', auth()->id())

            ->when($status === 'active', function ($query) {
                $query->where('p.status_pembayaran', 'paid')
                    ->where('v.status', 'active');
            })

            ->when($status === 'pending', function ($query) {
                $query->where('p.status_pembayaran', 'pending');
            })

            ->when($status === 'redeemed', function ($query) {
                $query->where('v.status', 'redeemed');
            })

            ->orderByDesc('p.created_at')
            ->select(
                'p.id as pesanan_id',
                'p.status_pembayaran',
                'v.kode_qr',
                'v.status as status_voucher',
                'd.jumlah',
                'd.harga_satuan',
                'pr.nama_produk',
                'pr.gambar',
                't.nama_toko',
                't.alamat'
            )
            ->get();

        return view('user::pesanan', compact('orders', 'status'));
    }
}
