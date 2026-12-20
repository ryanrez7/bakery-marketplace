<?php

namespace App\Modules\Admin\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminPayoutController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('payouts')
            ->leftJoin('bakeries', 'payouts.bakery_id', '=', 'bakeries.id')
            ->select(
                'payouts.*',
                'bakeries.name as bakery_name',
                'bakeries.phone as bakery_phone'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('bakeries.name', 'like', "%{$cari}%")
                    ->orWhere('payouts.account_name', 'like', "%{$cari}%")
                    ->orWhere('payouts.account_number', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('payouts.status', $request->status);
        }

        $ringkasan = [
            'jumlah' => DB::table('payouts')->count(),
            'total' => DB::table('payouts')->sum('amount'),
            'pending' => DB::table('payouts')
                ->where('status', 'pending')->count(),
            'paid' => DB::table('payouts')
                ->where('status', 'paid')->count(),
            'rejected' => DB::table('payouts')
                ->where('status', 'rejected')->count(),
        ];

        $payouts = $query
            ->orderByRaw("CASE WHEN payouts.status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('payouts.requested_at')
            ->orderByDesc('payouts.id')
            ->paginate(10)
            ->withQueryString();

        return view('admin::payout', compact('ringkasan', 'payouts'));
    }

    public function markPaid(int $id)
    {
        DB::transaction(function () use ($id) {
            $payout = DB::table('payouts')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $payout) {
                abort(404, 'Pengajuan payout tidak ditemukan.');
            }

            if ($payout->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payout' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            DB::table('payouts')
                ->where('id', $id)
                ->update([
                    'status' => 'paid',
                    'processed_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Payout berhasil ditandai sebagai sudah dibayar.');
    }

    public function reject(int $id)
    {
        DB::transaction(function () use ($id) {
            $payout = DB::table('payouts')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $payout) {
                abort(404, 'Pengajuan payout tidak ditemukan.');
            }

            if ($payout->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payout' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $bakery = DB::table('bakeries')
                ->where('id', $payout->bakery_id)
                ->lockForUpdate()
                ->first();

            if (! $bakery) {
                abort(404, 'Data toko tidak ditemukan.');
            }

            DB::table('bakeries')
                ->where('id', $payout->bakery_id)
                ->increment('available_balance', $payout->amount, [
                    'updated_at' => now(),
                ]);

            DB::table('payouts')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'processed_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Payout ditolak dan saldo berhasil dikembalikan.');
    }
}
