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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->string('kode_pembayaran', 40)->unique();
            $table->integer('termin_ke')->default(1);
            $table->string('metode_pembayaran', 50)->default('transfer_bca');
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status_pembayaran', ['pending', 'valid', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
