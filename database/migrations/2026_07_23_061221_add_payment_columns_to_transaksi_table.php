<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            $table->string('metode_pembayaran')
                  ->default('Tunai')
                  ->after('total_bayar');

            $table->decimal('jumlah_dibayar',12,2)
                  ->default(0)
                  ->after('metode_pembayaran');

            $table->decimal('kembalian',12,2)
                  ->default(0)
                  ->after('jumlah_dibayar');

        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'jumlah_dibayar',
                'kembalian'
            ]);
        });
    }
};