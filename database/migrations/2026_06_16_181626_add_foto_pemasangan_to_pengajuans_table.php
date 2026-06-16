<?php

   use Illuminate\Database\Migrations\Migration;
   use Illuminate\Database\Schema\Blueprint;
   use Illuminate\Support\Facades\Schema;

   return new class extends Migration
   {
       public function up(): void
       {
           Schema::table('pengajuans', function (Blueprint $table) {
               // Menambahkan kolom foto_pemasangan
               $table->string('foto_pemasangan')->nullable()->after('catatan_admin');
           });
       }

       public function down(): void
       {
           Schema::table('pengajuans', function (Blueprint $table) {
               $table->dropColumn('foto_pemasangan');
           });
       }
   };