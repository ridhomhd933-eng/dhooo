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
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel pelanggans
        $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
        $table->enum('level', ['Silver', 'Platinum', 'Gold']);
        $table->enum('status', ['Aktif', 'Tidak Aktif']);
        $table->date('tanggal_daftar');
        $table->date('masa_berlaku');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
