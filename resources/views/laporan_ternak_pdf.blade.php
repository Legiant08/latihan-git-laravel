<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Laporan Data Ternak</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #111; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 16px; }
        .kop-surat h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 12px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #444; }
        .meta-info { width: 100%; margin-bottom: 12px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px 8px; }
        .data-table th { background-color: #1e293b; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f1f5f9; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 36px; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; border: none; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>Unit Peternakan & Sistem Rekomendasi Pakan Mandiri</h2>
        <h4>Laporan Rekapitulasi Data Ternak & Estimasi Kebutuhan Pakan</h4>
        <p>Jl. Pendidikan No. 10, Tangerang Selatan | Sistem Informasi Tugas Pertemuan 17</p>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Jenis</b></td>
            <td style="width: 32%;">: {{ $jenisAktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td><b>Total Data</b></td>
            <td>: {{ $rekap['total_data'] }} Data</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Otomatis dari Sistem)</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 13%;">Kode</th>
                <th style="width: 24%;">Nama Ternak</th>
                <th style="width: 13%;">Jenis</th>
                <th style="width: 14%;">Status</th>
                <th style="width: 13%;">Pakan (Kg)</th>
                <th style="width: 17%;">Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->kode_ternak }}</td>
                    <td>{{ $item->nama_ternak }}</td>
                    <td class="text-center">{{ $item->jenis_ternak }}</td>
                    <td class="text-center">{{ $item->status_kesehatan }}</td>
                    <td class="text-right">{{ number_format($item->estimasi_pakan_kg, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->estimasi_biaya_pakan, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="text-right">Total Estimasi Pakan</td>
                <td class="text-right">{{ number_format($rekap['total_pakan_kg'], 0, ',', '.') }} Kg</td>
                <td class="text-right">-</td>
            </tr>
            <tr class="total-row" style="background-color: #dbeafe;">
                <td colspan="6" class="text-right">TOTAL ESTIMASI BIAYA PAKAN</td>
                <td class="text-right">Rp {{ number_format($rekap['total_biaya'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Penanggung Jawab Kandang</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggalCetak }}<br>
                <b>Admin Pengelola Sistem</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>