<?php

namespace Tests\Feature;

use Tests\TestCase;

class TugasTokoTest extends TestCase
{
    public function test_halaman_utama_tugas_toko_dapat_diakses(): void
    {
        $response = $this->get('/tugas-toko');

        $response->assertStatus(200);
        $response->assertSee('Katalog Pengujian Harga dan Stok Barang');
        $response->assertSee('Kopi Bubuk Robusta 250g');
    }

    public function test_error_handling_saat_stok_habis_tugas(): void
    {
        $response = $this->get('/tugas-toko/hitung/BRG03');

        $response->assertStatus(200);
        $response->assertSee('Stok barang habis');
    }

    public function test_kode_barang_tidak_ditemukan_menampilkan_404_tugas(): void
    {
        $response = $this->get('/tugas-toko/hitung/BRG999');

        $response->assertStatus(404);
    }
}