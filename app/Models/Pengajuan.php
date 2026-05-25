<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini untuk diisi data
    protected $fillable = [
        'user_id', 'nama_lengkap', 'alamat_lengkap', 
        'no_whatsapp', 'ktp', 'dokumen_pendukung', 
        'status', 'catatan_admin'
    ];
}