<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => true,
            'pesan' => 'Daftar koleksi buku berhasil diambil',
            'jumlah_data' => $bukus->count(),
            'data' => $bukus
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal! Periksa kembali data buku yang dikirim.',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan' => 'Berhasil menambahkan buku baru via POST /api/buku (201 Created)!',
            'data' => $buku
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku dengan ID tersebut tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Detail data buku ditemukan',
            'data' => $buku
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku dengan ID tersebut tidak ditemukan!'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku,' . $id,
            'judul_buku' => 'required|string|max:150',
            'penulis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal saat memperbarui data buku!',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil diperbarui!',
            'data' => $buku
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku dengan ID tersebut tidak ditemukan!'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil dihapus dari server API!'
        ], 200);
    }
}