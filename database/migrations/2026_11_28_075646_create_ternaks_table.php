<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ternaks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ternak', 20)->unique();
            $table->string('nama_ternak', 100);
            $table->string('jenis_ternak', 50); // Contoh: Sapi, Kambing, Unggas
            $table->string('status_kesehatan', 30); // Contoh: Sehat, Perawatan
            $table->integer('estimasi_pakan_kg');
            $table->integer('estimasi_biaya_pakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ternaks');
    }
};