<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanMandiriController extends Controller
{
    private function ambilDataMandiri($filter = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'MD-001',
                'tanggal' => '2026-12-01',
                'nama_item' => 'Layanan / Item Mandiri 1',
                'kategori' => 'Masuk',
                'nominal' => 500000,
            ],
            [
                'kode' => 'MD-002',
                'tanggal' => '2026-12-03',
                'nama_item' => 'Layanan / Item Mandiri 2',
                'kategori' => 'Keluar',
                'nominal' => 150000,
            ],
            [
                'kode' => 'MD-003',
                'tanggal' => '2026-12-05',
                'nama_item' => 'Layanan / Item Mandiri 3',
                'kategori' => 'Masuk',
                'nominal' => 750000,
            ],
        ];

        if ($filter !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($filter) {
                return $item['kategori'] === $filter;
            }));
        }

        return $semua_data;
    }

    private function hitungRekap($data)
    {
        $total_masuk = 0;
        $total_keluar = 0;

        foreach ($data as $item) {
            if ($item['kategori'] === 'Masuk') {
                $total_masuk += $item['nominal'];
            } else {
                $total_keluar += $item['nominal'];
            }
        }

        return [
            'total_masuk' => $total_masuk,
            'total_keluar' => $total_keluar,
            'saldo_akhir' => $total_masuk - $total_keluar,
        ];
    }

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'Semua');
        $data = $this->ambilDataMandiri($filter);
        $rekap = $this->hitungRekap($data);

        return view('mandiri_laporan_index', [
            'data' => $data,
            'filter_aktif' => $filter,
            'rekap' => $rekap,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $filter = $request->query('filter', 'Semua');
        $mode = $request->query('mode', 'download');
        $data = $this->ambilDataMandiri($filter);
        $rekap = $this->hitungRekap($data);

        $pdf = Pdf::loadView('mandiri_laporan_pdf', [
            'data' => $data,
            'filter_aktif' => $filter,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Mandiri-' . $filter . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    public function exportExcel(Request $request)
    {
        $filter = $request->query('filter', 'Semua');
        $data = $this->ambilDataMandiri($filter);
        $rekap = $this->hitungRekap($data);

        $nama_file = 'Laporan-Mandiri-' . $filter . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($data, $rekap) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Kode', 'Tanggal', 'Nama Item', 'Kategori', 'Nominal'], ';');

            $no = 1;
            foreach ($data as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['tanggal'],
                    $row['nama_item'],
                    $row['kategori'],
                    $row['nominal'],
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL MASUK', '', $rekap['total_masuk']], ';');
            fputcsv($handle, ['', '', '', 'TOTAL KELUAR', '', $rekap['total_keluar']], ';');
            fputcsv($handle, ['', '', '', 'SALDO AKHIR', '', $rekap['saldo_akhir']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}