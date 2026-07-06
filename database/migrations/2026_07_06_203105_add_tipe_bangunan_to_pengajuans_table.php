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
    Schema::table('pengajuans', function (Blueprint $table) {
        $table->string('tipe_bangunan')->nullable()->after('bukti_pembayaran');
    });
}

public function down(): void
{
    Schema::table('pengajuans', function (Blueprint $table) {
        $table->dropColumn('tipe_bangunan');
    });
}
};
