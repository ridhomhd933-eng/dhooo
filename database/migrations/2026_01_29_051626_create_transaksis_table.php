<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Tabel Transaksi Laundry (Disesuaikan: Paket diganti Member)
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->string('kode_transaksi')->unique();
        $table->foreignId('pelanggan_id')->constrained('pelanggans');
        $table->foreignId('member_id')->nullable()->constrained('members')->onDelete('set null');
        $table->foreignId('service_id')->constrained('services');
        $table->integer('berat'); 
        $table->decimal('total_bayar', 15, 2);
        $table->enum('status_bayar', ['Lunas', 'Belum Lunas']);
        $table->enum('status_laundry', ['Baru', 'Proses', 'Selesai']);
        $table->date('tanggal_masuk');
        $table->text('keterangan')->nullable();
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
