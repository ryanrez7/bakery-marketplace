<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalMitra = DB::table('toko')->count();

        $totalMenu = DB::table('menu')
            ->where('status', 'Tersedia')
            ->count();

        $transaksiHariIni = DB::table('transaksi')
            ->whereDate('tanggal_transaksi', today())
            ->count();

        $payoutPending = DB::table('payouts')
            ->where('status', 'pending');

        $jumlahPayoutPending = (clone $payoutPending)->count();
        $totalPayoutPending = (clone $payoutPending)->sum('amount');

        $stats = [
            [
                'label' => 'Total Mitra',
                'value' => number_format($totalMitra, 0, ',', '.'),
                'note' => 'Toko terdaftar'
            ],
            [
                'label' => 'Makanan Tersedia',
                'value' => number_format($totalMenu, 0, ',', '.'),
                'note' => 'Menu berstatus tersedia'
            ],
            [
                'label' => 'Transaksi Hari Ini',
                'value' => number_format($transaksiHariIni, 0, ',', '.'),
                'note' => 'Transaksi pada hari ini'
            ],
            [
                'label' => 'Payout Pending',
                'value' => 'Rp ' . number_format($totalPayoutPending, 0, ',', '.'),
                'note' => $jumlahPayoutPending . ' pengajuan'
            ],
        ];

        // Grafik aktivitas 7 hari terakhir
        $tanggalMulai = Carbon::today()->subDays(6);
        $tanggalSelesai = Carbon::today();

        $labels = [];
        $dataTransaksi = [];
        $dataMitra = [];

        $transaksiHarian = DB::table('transaksi')
            ->selectRaw('DATE(tanggal_transaksi) as tanggal, COUNT(*) as jumlah')
            ->whereBetween('tanggal_transaksi', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalSelesai->copy()->endOfDay()
            ])
            ->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        $mitraHarian = DB::table('toko')
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah')
            ->whereBetween('created_at', [
                $tanggalMulai->copy()->startOfDay(),
                $tanggalSelesai->copy()->endOfDay()
            ])
            ->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        for ($i = 0; $i < 7; $i++) {
            $tanggal = $tanggalMulai->copy()->addDays($i);
            $key = $tanggal->format('Y-m-d');

            $labels[] = $tanggal->format('d/m');
            $dataTransaksi[] = (int) ($transaksiHarian[$key] ?? 0);
            $dataMitra[] = (int) ($mitraHarian[$key] ?? 0);
        }

        $chart = [
            'labels' => $labels,
            'transaksi' => $dataTransaksi,
            'mitra' => $dataMitra,
        ];

        // Tiga menu paling banyak terjual
        $hasilMenu = DB::table('menu as m')
            ->leftJoin('detail_transaksi as d', 'd.menu_id', '=', 'm.id')
            ->select(
                'm.id',
                'm.nama_menu',
                DB::raw('COALESCE(SUM(d.jumlah), 0) as total_terjual')
            )
            ->groupBy('m.id', 'm.nama_menu')
            ->orderByDesc('total_terjual')
            ->limit(3)
            ->get();

        $penjualanTertinggi = max(
            1,
            (int) $hasilMenu->max('total_terjual')
        );

        $topFoods = $hasilMenu->map(function ($menu) use ($penjualanTertinggi) {
            return [
                'name' => $menu->nama_menu,
                'sold' => (int) $menu->total_terjual,
                'percent' => (int) round(
                    ($menu->total_terjual / $penjualanTertinggi) * 100
                ),
            ];
        });

        return view('admin::dashboard', compact(
            'stats',
            'chart',
            'topFoods'
        ));
    }
}
