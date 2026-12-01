<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'pesan' => 'Daftar data buku berhasil diambil',
            'data' => Buku::orderBy('id', 'asc')->get(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|unique:bukus,kode_buku',
            'judul_buku' => 'required|string',
            'penulis' => 'required|string',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($validator->validated());

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil ditambahkan',
            'data' => $buku,
        ], 201);
    }

    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil diambil',
            'data' => $buku,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|unique:bukus,kode_buku,'.$id,
            'judul_buku' => 'required|string',
            'penulis' => 'required|string',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku->update($validator->validated());

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil diperbarui',
            'data' => $buku->fresh(),
        ], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil dihapus',
        ], 200);
    }
}
