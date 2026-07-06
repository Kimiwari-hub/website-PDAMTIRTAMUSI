<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_resi', 
        'user_id',
        'nama_lengkap',
        'alamat_lengkap',
        'no_whatsapp',
        'ktp',
        'kk',
        'dokumen_pendukung',
        'status',
        'catatan_admin',
        'foto_pemasangan',
        'bukti_pembayaran',
        'tipe_bangunan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}