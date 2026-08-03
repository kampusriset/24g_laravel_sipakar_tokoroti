<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            // hapus FK lama
            $table->dropForeign(['id_pegawai']);

            // ubah nama kolom
            $table->renameColumn('id_pegawai', 'id_user');
        });

        Schema::table('transaksi', function (Blueprint $table) {

            // buat FK baru
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            $table->dropForeign(['id_user']);

        });

        Schema::table('transaksi', function (Blueprint $table) {

            $table->renameColumn('id_user', 'id_pegawai');

            $table->foreign('id_pegawai')
                ->references('id_pegawai')
                ->on('pegawai')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

        });
    }
};