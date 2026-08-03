<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {

            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_transaksi');

            $table->enum('metode_pembayaran', [
                'Tunai',
                'Transfer',
                'QRIS'
            ]);

            $table->decimal('jumlah_dibayar', 12, 2);

            $table->decimal('jumlah_kembalian', 12, 2)->default(0);

            $table->date('tanggal_pembayaran');

            $table->timestamps();

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};