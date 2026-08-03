<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {

            $table->id('id_transaksi');

            $table->dateTime('tanggal_transaksi');

            $table->unsignedBigInteger('id_pegawai');

            $table->decimal('total_bayar', 12, 2);

            $table->enum('status_transaksi', [
                'Pending',
                'Selesai',
                'Dibatalkan'
            ])->default('Pending');

            $table->timestamps();

            $table->foreign('id_pegawai')
                ->references('id_pegawai')
                ->on('pegawai')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};