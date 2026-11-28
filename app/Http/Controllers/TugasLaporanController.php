<?php

namespace App\Http\Controllers;

use App\Models\Ternak;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TugasLaporanController extends Controller
{
    private function ambilDataTerfilter(?string $jenis)
    {
        $jenis =$jenis ?: 'Semua';

        $query = Ternak::query()->orderBy('kode_ternak');

        if ($jenis !== 'Semua') {
            $query->where('jenis_ternak',$jenis);
        }

        $items =$query->get();

        $rekap = [
            'total_data' => $items->count(),
            'total_pakan_kg' => $items->sum('estimasi_pakan_kg'),
            'total_biaya' => $items->sum('estimasi_biaya_pakan'),
        ];

        return [$jenis, $items,$rekap];
    }

    public function index(Request $request)
    {
        [$jenisAktif, $items,$rekap] = $this->ambilDataTerfilter($request->query('jenis'));

        return view('laporan_ternak', compact('jenisAktif', 'items', 'rekap'));
    }

    public function exportPdf(Request $request)
    {
        [$jenisAktif,$items, $rekap] =$this->ambilDataTerfilter($request->query('jenis'));$mode = $request->query('mode', 'download');$tanggalCetak = now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('laporan_ternak_pdf', compact('jenisAktif', 'items', 'rekap', 'tanggalCetak'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Ternak-' .$jenisAktif . '-' . now()->format('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    public function exportExcel(Request $request)
    {
        [$jenisAktif, $items,$rekap] = $this->ambilDataTerfilter($request->query('jenis'));
        $namaFile = 'Laporan-Ternak-' .$jenisAktif . '-' . now()->format('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ];

        return response()->streamDownload(function () use ($items, $rekap) {$handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Ternak',
                'Nama Ternak',
                'Jenis Ternak',
                'Status Kesehatan',
                'Estimasi Pakan (Kg)',
                'Estimasi Biaya Pakan (Rp)',
            ], ';');

            $no = 1;
            foreach ($items as$row) {
                fputcsv($handle, [$no++,
                    $row->kode_ternak,$row->nama_ternak,
                    $row->jenis_ternak,$row->status_kesehatan,
                    $row->estimasi_pakan_kg,$row->estimasi_biaya_pakan,
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL ESTIMASI PAKAN (KG)',$rekap['total_pakan_kg'], ''], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL ESTIMASI BIAYA (RP)', '',$rekap['total_biaya']], ';');

            fclose($handle);
        }, $namaFile,$headers);
    }
}