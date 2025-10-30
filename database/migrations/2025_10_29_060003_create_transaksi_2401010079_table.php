<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksi_2401010079', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 20)->unique();
            $table->decimal('total_harga', 12, 2);
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('transaksi_detail_2401010079', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_2401010079')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barang_2401010079')->onDelete('cascade');
            $table->integer('qty');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transaksi_detail_2401010079');
        Schema::dropIfExists('transaksi_2401010079');
    }
};

