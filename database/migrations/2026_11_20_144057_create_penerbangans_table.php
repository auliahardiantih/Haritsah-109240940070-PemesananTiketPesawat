<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penerbangans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penerbangan'); // contoh: GA-402
            $table->string('maskapai');          // contoh: Garuda Indonesia
            $table->string('asal');              // contoh: Jakarta (CGK)
            $table->string('tujuan');            // contoh: Bali (DPS)
            $table->string('kota_tujuan');       // contoh: Bali
            $table->dateTime('waktu_berangkat');
            $table->dateTime('waktu_tiba');
            $table->integer('harga');
            $table->integer('sisa_kursi');
            $table->string('gambar_destinasi');  // path gambar di public/images/
            $table->string('aksen_warna');       // biru, jingga, teal, coral
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerbangans');
    }
};