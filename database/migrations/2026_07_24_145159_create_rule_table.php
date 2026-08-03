<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rule', function (Blueprint $table) {

            $table->id('id_rule');

            $table->unsignedBigInteger('id_produk');

            $table->unsignedBigInteger('id_gejala');

            $table->decimal('cf_pakar', 4, 2);

            $table->timestamps();

            $table->foreign('id_produk')
                ->references('id_produk')
                ->on('produk')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('id_gejala')
                ->references('id_gejala')
                ->on('gejala')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rule');
    }
};