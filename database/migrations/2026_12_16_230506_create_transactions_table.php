<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->date('tanggal_transaksi');
            $table->string('nama_pelanggan', 150);
            $table->string('no_whatsapp_pelanggan', 20)->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('total_transaksi', 15, 2);
            $table->enum('status_pembayaran', ['belum_bayar', 'pembayaran_sebagian', 'lunas'])->default('belum_bayar');
            $table->string('kesimpulan_kode', 10)->nullable();
            $table->foreign('kesimpulan_kode')->references('kode_kesimpulan')->on('conclusions')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
