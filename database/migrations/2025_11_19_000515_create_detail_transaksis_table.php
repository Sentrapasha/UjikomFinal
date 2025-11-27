<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->bigIncrements('iddetail');

            // relasi ke transaksi
            $table->string('no_bon');

            // relasi ke barang
            $table->unsignedBigInteger('idbarang');

            // detail pembelian
            $table->integer('qty');
            $table->decimal('harga',12,2);
            $table->decimal('subtotal',12,2);

            $table->timestamps();

            // foreign key
            $table->foreign('no_bon')->references('no_bon')->on('transaksis')->onDelete('cascade');

            $table->foreign('idbarang')->references('idbarang')->on('barangs')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
