<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Memanggil Model Laboratorium agar bisa digunakan di Controller ini
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // 1. Fungsi halaman utama (/laboratorium)
    public function index()
    {
        $semua_lab = Laboratorium::ambilSemuaLab();

        // Menghitung akumulasi total unit PC dari seluruh lab
        $total_pc = 0;
        foreach ($semua_lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'filter_aktif' => 'Semua',
            'data_lab' => $semua_lab,
            'total_pc' => $total_pc
        ]);
    }

    // 2. Fungsi halaman detail satu lab (/laboratorium/detail/{kode})
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        // Jika kode lab tidak ditemukan, tampilkan error 404
        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // 3. Fungsi filter berdasarkan status (/laboratorium/status/{status?})
    public function statusLab($status = 'Tersedia')
    {
        $lab_terfilter = Laboratorium::filterBerdasarkanStatus($status);

        // Menghitung total PC khusus untuk lab yang sedang difilter
        $total_pc = 0;
        foreach ($lab_terfilter as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium (' . ucwords($status) . ')',
            'filter_aktif' => $status,
            'data_lab' => $lab_terfilter,
            'total_pc' => $total_pc
        ]);
    }
}