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

        Schema::create('transaksis', function (Blueprint $table) {

            $table->string('no_bon')->primary();

            $table->unsignedBigInteger('idkamin');
            $table->foreign('idkamin')->references('idkamin')->on('users')->onDelete('restrict');

            $table->unsignedBigInteger('idpelanggan')->nullable();
            $table->foreign('idpelanggan')->references('idpelanggan')->on('pelanggans')->onDelete('set null');

            $table->dateTime('tgl');

            $table->decimal('total', 12, 2);

            $table->unsignedBigInteger('iddiskon')->nullable();
            $table->foreign('iddiskon')->references('iddiskon')->on('diskons')->onDelete('set null');

            $table->decimal('diskon_manual', 5, 2)->default(0);

            $table->decimal('bayar', 12, 2);

            $table->decimal('kembalian', 12, 2);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
