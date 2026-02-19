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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('nama_barang');
            $table->integer('harga_beli');
            $table->integer('supplier_id');
            $table->integer('kategori_id');
            $table->integer('stok');
            $table->timestamps();
            // $table->foreignId('supplier_id')->constrained();
            // $table->foreignId('kategori_id')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
