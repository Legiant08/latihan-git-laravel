<?php

namespace App\Models;

class Laboratorium
{
    // Menyimpan minimal 5 data ruang laboratorium secara statis
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => '40 PC Core i5 RAM 16GB, Proyektor Epson, AC Sentral, Papan Tulis Kaca, LAN Gigabit.'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 32,
            'status' => 'Tersedia',
            'fasilitas' => '32 PC Dual NIC, Rack Server, Cisco Router & Switch Manageable, Crimping Tools, MikroTik.'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 PC Workstation GPU RTX 3060, Smart TV 65 Inch, High-Speed Wi-Fi 6.'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Multimedia & Teknologi Imersif (AR/VR)',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Tersedia',
            'fasilitas' => '20 PC Grafis Tinggi, 5 Unit Meta Quest VR Headset, Drawing Tablet Wacom, Green Screen.'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Basis Data & Sistem Informasi',
            'penanggung_jawab' => 'Andi Pratama, S.T., M.Cs.',
            'kapasitas_pc' => 35,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '35 PC Core i5, Lokal Database Server, Proyektor Short-Throw, AC Split 2 PK.'
        ]
    ];

    // Method 1: Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mengembalikan satu data lab spesifik berdasarkan kode_lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            // Pencocokan tidak peka huruf besar/kecil (case-insensitive)
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}