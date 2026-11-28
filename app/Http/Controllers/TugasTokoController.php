<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TugasTokoController extends Controller
{
    private $barang = [
        'BRG01' => [
            'nama' => 'Kopi Bubuk Robusta 250g',
            'harga' => 40000,
            'diskon_persen' => 10,
            'stok' => 15
        ],
        'BRG02' => [
            'nama' => 'Cuka Apel Organik 500ml',
            'harga' => 65000,
            'diskon_persen' => -5,
            'stok' => 8
        ],
        'BRG03' => [
            'nama' => 'Sambel Pecel Kemasan',
            'harga' => 18000,
            'diskon_persen' => 0,
            'stok' => 0
        ]
    ];

    public function index()
    {
        return view('tugas_toko_index', [
            'barang' => $this->barang
        ]);
    }

    public function hitungHarga(Request $request, $kode)
    {
        if (!isset($this->barang[$kode])) {
            Log::warning("Tugas Toko - Akses kode barang tidak terdaftar: {$kode}");
            abort(404, "Barang dengan kode {$kode} tidak ditemukan.");
        }

        $item = $this->barang[$kode];

        if ($request->query('debug') == '1') {
            dd([
                'DEBUG_MODE' => 'Cek data barang sebelum hitung transaksi',
                'kode' => $kode,
                'detail_barang' => $item
            ]);
        }

        try {
            if ($item['stok'] <= 0) {
                throw new \Exception("Stok barang habis (0 unit). Transaksi tidak dapat diproses.");
            }

            if ($item['diskon_persen'] < 0 || $item['diskon_persen'] > 100) {
                throw new \Exception("Persentase diskon tidak wajar ({$item['diskon_persen']}%).");
            }

            // Perbaikan Logical Error: sebelumnya harga + potongan, seharusnya harga - potongan
            $potongan = ($item['harga'] * $item['diskon_persen']) / 100;
            $harga_akhir = $item['harga'] - $potongan;

            Log::info("Tugas Toko - Berhasil hitung harga barang {$kode}", ['harga_akhir' => $harga_akhir]);

            return view('tugas_toko_hasil', [
                'kode' => $kode,
                'item' => $item,
                'harga_akhir' => number_format($harga_akhir, 0, ',', '.'),
                'pesan_error' => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Tugas Toko - Gagal memproses barang {$kode}: " . $e->getMessage());

            return view('tugas_toko_hasil', [
                'kode' => $kode,
                'item' => $item,
                'harga_akhir' => '0',
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}