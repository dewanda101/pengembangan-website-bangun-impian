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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_klien');
            $table->string('email_klien');
            $table->string('no_telepon', 30);
            $table->text('alamat_proyek');
            $table->string('jenis_proyek');
            $table->date('tanggal_mulai_rencana')->nullable();
            $table->decimal('total_biaya', 15, 2)->default(0);
            $table->enum('status', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'diverifikasi',
                'dalam_pengerjaan',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
