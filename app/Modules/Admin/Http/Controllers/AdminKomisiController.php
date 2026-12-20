<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminKomisiController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('transaksi as t')
            ->leftJoin('toko as tk', 'tk.id', '=', 't.toko_id')
            ->select(
                't.id',
                't.tanggal_transaksi',
                'tk.nama_toko',
                'tk.kategori',
                't.total_harga',
                't.komisi',
                't.status'
            );

        // Filter berdasarkan nama toko
        $cari = $request->query('cari');

        if ($cari) {
            $query->where('tk.nama_toko', 'like', '%' . $cari . '%');
        }

        // Filter berdasarkan status
        $status = $request->query('status');

        if ($status) {
            $query->where('t.status', $status);
        }

        // Riwayat transaksi
        $riwayat = $query
            ->orderByDesc('t.tanggal_transaksi')
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => \Carbon\Carbon::parse(
                        $item->tanggal_transaksi
                    )->format('d M Y'),
                    'mitra' => $item->nama_toko ?? 'Toko tidak ditemukan',
                    'kategori' => $item->kategori ?? '-',
                    'transaksi' => (float) $item->total_harga,
                    'komisi' => (float) $item->komisi,
                    'status' => $item->status,
                ];
            });

        // Ringkasan komisi dari seluruh transaksi
        $ringkasanQuery = DB::table('transaksi');

        $ringkasan = [
            'totalKomisi' => (clone $ringkasanQuery)
                ->where('status', 'Diterima')
                ->sum('komisi'),

            'menunggu' => (clone $ringkasanQuery)
                ->where('status', 'Menunggu')
                ->sum('komisi'),

            'transaksi' => (clone $ringkasanQuery)
                ->sum('total_harga'),

            'jumlahTransaksi' => (clone $ringkasanQuery)
                ->count(),

            'persen' => (clone $ringkasanQuery)->sum('total_harga') > 0
                ? round(
                    ((clone $ringkasanQuery)->sum('komisi') /
                    (clone $ringkasanQuery)->sum('total_harga')) * 100,
                    2
                )
                : 0,
        ];

        return view('admin::komisi', compact(
            'ringkasan',
            'riwayat',
            'cari',
            'status'
        ));
    }
}
