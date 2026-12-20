<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminMitraController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('toko as t')
            ->leftJoin('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->select(
                't.*',
                'b.name as bakery_name',
                'b.is_active as bakery_active'
            );

        if ($request->filled('cari')) {
            $query->where('t.nama_toko', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('status')) {
            $query->where('t.status', $request->status);
        }

        $mitra = $query
            ->orderByDesc('t.created_at')
            ->paginate(10)
            ->withQueryString();

        $totalMitra = DB::table('toko')->count();
        $mitraAktif = DB::table('toko')
            ->where('status', 'Aktif')
            ->count();
        $mitraNonaktif = DB::table('toko')
            ->where('status', 'Nonaktif')
            ->count();

        // Daftar Bakery untuk pilihan relasi Outlet.
        $bakeries = DB::table('bakeries as b')
            ->leftJoin('toko as linked', 'linked.bakery_id', '=', 'b.id')
            ->select(
                'b.id',
                'b.name',
                'b.is_active',
                'linked.id as linked_toko_id',
                'linked.nama_toko as linked_toko_name'
            )
            ->orderBy('b.name')
            ->get();

        return view('admin::mitra', compact(
            'mitra',
            'totalMitra',
            'mitraAktif',
            'mitraNonaktif',
            'bakeries'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
            'bakery_id' => 'nullable|integer|exists:bakeries,id',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $bakeryId = $validated['bakery_id'] ?? null;

                if ($bakeryId) {
                    // Kunci record Bakery agar tidak terhubung ganda
                    // saat ada dua proses penyimpanan bersamaan.
                    $bakery = DB::table('bakeries')
                        ->where('id', $bakeryId)
                        ->lockForUpdate()
                        ->first();

                    if (!$bakery) {
                        throw ValidationException::withMessages([
                            'bakery_id' => 'Data Bakery tidak ditemukan.',
                        ]);
                    }

                    $alreadyLinked = DB::table('toko')
                        ->where('bakery_id', $bakeryId)
                        ->exists();

                    if ($alreadyLinked) {
                        throw ValidationException::withMessages([
                            'bakery_id' => 'Bakery tersebut sudah terhubung dengan toko lain.',
                        ]);
                    }
                }

                DB::table('toko')->insert([
                    'nama_toko' => $validated['nama_toko'],
                    'kategori' => $validated['kategori'],
                    'alamat' => $validated['alamat'],
                    'no_telepon' => $validated['no_telepon'],
                    'status' => $validated['status'],
                    'bakery_id' => $bakeryId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($bakeryId) {
                    DB::table('bakeries')
                        ->where('id', $bakeryId)
                        ->update([
                            'name' => $validated['nama_toko'],
                            'phone' => $validated['no_telepon'],
                            'address' => $validated['alamat'],
                            'is_active' => $validated['status'] === 'Aktif',
                            'updated_at' => now(),
                        ]);
                }
            });

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return redirect()
                ->route('admin.mitra')
                ->withInput()
                ->with('error', 'Gagal menghubungkan toko dengan Bakery. Periksa kembali relasi datanya.');
        }

        return redirect()
            ->route('admin.mitra')
            ->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
            'bakery_id' => 'nullable|integer|exists:bakeries,id',
        ]);

        try {
            DB::transaction(function () use ($validated, $id) {
                $toko = DB::table('toko')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$toko) {
                    abort(404, 'Data mitra tidak ditemukan.');
                }

                $oldBakeryId = $toko->bakery_id
                    ? (int) $toko->bakery_id
                    : null;

                $newBakeryId = !empty($validated['bakery_id'])
                    ? (int) $validated['bakery_id']
                    : null;

                if ($oldBakeryId !== $newBakeryId) {
                    // Jangan memindahkan Bakery apabila toko sudah
                    // mempunyai menu atau riwayat transaksi.
                    if ($oldBakeryId && $this->hasOperationalData($id, $oldBakeryId)) {
                        throw ValidationException::withMessages([
                            'bakery_id' => 'Relasi Outlet tidak dapat diubah karena toko sudah memiliki menu atau riwayat transaksi.',
                        ]);
                    }

                    if ($newBakeryId) {
                        $bakery = DB::table('bakeries')
                            ->where('id', $newBakeryId)
                            ->lockForUpdate()
                            ->first();

                        if (!$bakery) {
                            throw ValidationException::withMessages([
                                'bakery_id' => 'Data Bakery tidak ditemukan.',
                            ]);
                        }

                        $alreadyLinked = DB::table('toko')
                            ->where('bakery_id', $newBakeryId)
                            ->where('id', '<>', $id)
                            ->exists();

                        if ($alreadyLinked) {
                            throw ValidationException::withMessages([
                                'bakery_id' => 'Bakery tersebut sudah terhubung dengan toko lain.',
                            ]);
                        }
                    }
                }

                DB::table('toko')
                    ->where('id', $id)
                    ->update([
                        'nama_toko' => $validated['nama_toko'],
                        'kategori' => $validated['kategori'],
                        'alamat' => $validated['alamat'],
                        'no_telepon' => $validated['no_telepon'],
                        'status' => $validated['status'],
                        'bakery_id' => $newBakeryId,
                        'updated_at' => now(),
                    ]);

                // Putuskan status Bakery lama jika relasi dilepas.
                if (
                    $oldBakeryId &&
                    $oldBakeryId !== $newBakeryId
                ) {
                    DB::table('bakeries')
                        ->where('id', $oldBakeryId)
                        ->update([
                            'is_active' => false,
                            'updated_at' => now(),
                        ]);
                }

                // Sinkronkan status Bakery yang baru atau yang tetap terhubung.
                if ($newBakeryId) {
                    DB::table('bakeries')
                        ->where('id', $newBakeryId)
                        ->update([
                            'name' => $validated['nama_toko'],
                            'phone' => $validated['no_telepon'],
                            'address' => $validated['alamat'],
                            'is_active' => $validated['status'] === 'Aktif',
                            'updated_at' => now(),
                        ]);
                }
            });

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return redirect()
                ->route('admin.mitra')
                ->withInput()
                ->with('error', 'Gagal memperbarui data mitra. Periksa kembali relasi Outlet.');
        }

        return redirect()
            ->route('admin.mitra')
            ->with('success', 'Data mitra berhasil diperbarui.');
    }

    /**
     * Melindungi relasi Bakery yang sudah digunakan oleh operasional Outlet.
     */
    private function hasOperationalData(int $tokoId, int $bakeryId): bool
    {
        return DB::table('menu')
                ->where('toko_id', $tokoId)
                ->exists()
            || DB::table('transaksi')
                ->where('toko_id', $tokoId)
                ->exists()
            || DB::table('products')
                ->where('bakery_id', $bakeryId)
                ->exists()
            || DB::table('orders')
                ->where('bakery_id', $bakeryId)
                ->exists()
            || DB::table('vouchers')
                ->where('bakery_id', $bakeryId)
                ->exists()
            || DB::table('payouts')
                ->where('bakery_id', $bakeryId)
                ->exists();
    }

    public function destroy($id)
    {
        $toko = DB::table('toko')
            ->where('id', $id)
            ->first();

        if (!$toko) {
            abort(404);
        }

        if ($toko->bakery_id) {
            return redirect()
                ->route('admin.mitra')
                ->with('error', 'Toko masih terhubung dengan akun Outlet. Relasi harus diselesaikan terlebih dahulu.');
        }

        if (
            DB::table('transaksi')->where('toko_id', $id)->exists()
            || DB::table('menu')->where('toko_id', $id)->exists()
        ) {
            return redirect()
                ->route('admin.mitra')
                ->with('error', 'Toko tidak dapat dihapus karena masih memiliki menu atau riwayat transaksi.');
        }

        DB::table('toko')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.mitra')
            ->with('success', 'Mitra berhasil dihapus.');
    }
}