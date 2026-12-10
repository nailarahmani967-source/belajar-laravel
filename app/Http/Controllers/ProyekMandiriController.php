<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProyekMandiriController extends Controller
{
    private array $dataBarang = [
        'BRG01' => [
            'nama' => 'Buku Modul Laravel',
            'harga' => 50000,
            'stok' => 10,
        ],
        'BRG02' => [
            'nama' => 'Flashdisk 32GB',
            'harga' => 75000,
            'stok' => 0,
        ],
    ];

    public function index()
    {
        return view('proyek_mandiri_index', [
            'judul' => 'Modul Proyek Mandiri QA',
            'barang' => $this->dataBarang,
        ]);
    }

    public function hitung(Request $request, string $kode)
    {
        if (!isset($this->dataBarang[$kode])) {
            Log::warning("Kode barang tidak ditemukan: {$kode}");
            abort(404, "Data dengan kode {$kode} tidak ditemukan.");
        }

        $item = $this->dataBarang[$kode];
        $jumlah = (int) $request->query('jumlah', 1);

        try {
            if ($jumlah <= 0 || $item['stok'] <= 0 || $jumlah > $item['stok']) {
                throw new \Exception('Jumlah atau stok tidak valid.');
            }

            $total = $item['harga'] * $jumlah;

            return response()->json([
                'kode' => $kode,
                'jumlah' => $jumlah,
                'total' => $total,
            ], 200);
        } catch (\Throwable $e) {
            Log::error("Gagal hitung proyek mandiri ({$kode}): " . $e->getMessage());

            return response($e->getMessage(), 200);
        }
    }
}