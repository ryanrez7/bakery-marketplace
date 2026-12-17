<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProdukController extends Controller
{
    // READ: Menampilkan semua produk
    public function index(): JsonResponse
    {
        $produk = Menu::with('toko')->get();

        return response()->json([
            'message' => 'Data produk berhasil ditampilkan',
            'data' => $produk
        ], 200);
    }

    // READ: Menampilkan detail produk
    public function show($id): JsonResponse
    {
        $produk = Menu::with('toko')->find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail produk berhasil ditampilkan',
            'data' => $produk
        ], 200);
    }

    // CREATE: Menambahkan produk
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'toko_id' => ['required', 'exists:toko,id'],
            'nama_produk' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $produk = Menu::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk
        ], 201);
    }

    // UPDATE: Mengubah produk
    public function update(Request $request, $id): JsonResponse
    {
        $produk = Menu::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $data = $request->validate([
            'toko_id' => ['sometimes', 'required', 'exists:toko,id'],
            'nama_produk' => ['sometimes', 'required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $produk->update($data);

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'data' => $produk
        ], 200);
    }

    // DELETE: Menghapus produk
    public function destroy($id): JsonResponse
    {
        $produk = Menu::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}
