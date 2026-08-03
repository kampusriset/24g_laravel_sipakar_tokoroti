<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {

            $table->foreignId('id_user')
                ->nullable()
                ->after('id_pegawai')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {

            $table->dropForeign(['id_user']);
            $table->dropColumn('id_user');

        });
    }
};