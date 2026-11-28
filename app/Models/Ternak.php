<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Latihan Git - catatan model Ternak
class Ternak extends Model
{
    use HasFactory;

    // Nama tabel (opsional kalau sudah jamak 'ternaks', tapi bagus ditulis biar jelas)
    protected $table = 'ternaks';

    // Kolom yang boleh diisi massal (saat create / update)
    protected $fillable = [
        'kode_ternak',
        'nama_ternak',
        'jenis_ternak',
        'status_kesehatan',
        'estimasi_pakan_kg',
        'estimasi_biaya_pakan',
    ];
}