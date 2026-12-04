<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerbangan_id')->constrained()->onDelete('cascade');
            $table->string('kode_booking')->unique();
            $table->string('nama_penumpang');
            $table->string('email_penumpang');
            $table->string('no_hp');
            $table->integer('jumlah_kursi');
            $table->integer('total_bayar');
            $table->string('status')->default('Dikonfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
