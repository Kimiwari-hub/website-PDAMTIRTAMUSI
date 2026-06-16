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
    Schema::create('pengajuans', function (Blueprint $table) {
        $table->id();
        $table->string('no_resi')->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Menghubungkan ke tabel users (si b)
        $table->string('nama_lengkap');
        $table->text('alamat_lengkap');
        $table->string('no_whatsapp');
        $table->string('ktp'); // Untuk menyimpan nama file foto KTP
        $table->string('dokumen_pendukung')->nullable(); // Dokumen tambahan (opsional)
        $table->string('status')->default('Pending'); // Status: Pending, Disetujui, Ditolak
        $table->text('catatan_admin')->nullable(); // Alasan jika ditolak / pesan dari admin
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
