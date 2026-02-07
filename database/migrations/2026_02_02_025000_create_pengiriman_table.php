<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penjualan')->constrained('penjualan')->cascadeOnDelete();
            $table->string('no_invoice')->unique();
            $table->date('tgl_kirim');
            $table->date('tgl_tiba')->nullable();
            $table->enum('status_kirim', ['Sedang dikirim', 'Tiba di Tujuan']);
            $table->string('nama_kurir');
            $table->string('telpon_kurir');
            $table->string('bukti_foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
