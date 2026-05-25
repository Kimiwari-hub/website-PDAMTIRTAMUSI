<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi form
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        // 2. Upload File KTP
        $ktpPath = $request->file('ktp')->store('pengajuan/ktp', 'public');
        
        // 3. Upload File Dokumen (Jika ada)
        $dokumenPath = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPath = $request->file('dokumen_pendukung')->store('pengajuan/dokumen', 'public');
        }

        // 4. Simpan ke database
        Pengajuan::create([
            'user_id' => Auth::id(),
            'nama_lengkap' => $request->nama_lengkap,
            'alamat_lengkap' => $request->alamat_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
            'ktp' => $ktpPath,
            'dokumen_pendukung' => $dokumenPath,
            'status' => 'Pending', // Status awal otomatis Pending
        ]);

        // 5. Kembali ke halaman dashboard dengan pesan sukses
        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim!');
    }
}