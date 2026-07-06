<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'kk' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $ktpPath = $request->file('ktp')->store('pengajuan/ktp', 'public');
        $kkPath = $request->file('kk')->store('pengajuan/kk', 'public');

        $no_resi = 'PDAM-' . date('Ymd') . '-' . rand(1000, 9999);

        Pengajuan::create([
            'no_resi' => $no_resi,
            'user_id' => Auth::id(),
            'nama_lengkap' => $request->nama_lengkap,
            'alamat_lengkap' => $request->alamat_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
            'ktp' => $ktpPath,
            'kk' => $kkPath,
            'status' => 'Pending', 
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim! Nomor Resi Anda: ' . $no_resi);
    }

    public function edit($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        // PERBAIKAN 1: Izinkan edit jika statusnya Pending ATAU Ditolak
        if (!in_array($pengajuan->status, ['Pending', 'Ditolak'])) {
            abort(403, 'Akses ditolak. Pengajuan yang sudah diproses tidak dapat diedit.');
        }

        return view('pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if (!in_array($pengajuan->status, ['Pending', 'Ditolak'])) {
            abort(403, 'Akses ditolak. Pengajuan yang sudah diproses tidak dapat diedit.');
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'no_whatsapp' => 'required|string|max:20',
            'ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'alamat_lengkap' => $request->alamat_lengkap,
            'no_whatsapp' => $request->no_whatsapp,
        ];

        if ($request->hasFile('ktp')) {
            Storage::disk('public')->delete($pengajuan->ktp);
            $data['ktp'] = $request->file('ktp')->store('pengajuan/ktp', 'public');
        }

        if ($request->hasFile('kk')) {
            if($pengajuan->kk) Storage::disk('public')->delete($pengajuan->kk);
            $data['kk'] = $request->file('kk')->store('pengajuan/kk', 'public');
        }

        // Jika pelanggan memperbaiki berkas yang Ditolak, kembalikan statusnya ke Pending
        if ($pengajuan->status === 'Ditolak') {
            $data['status'] = 'Pending';
        }

        $pengajuan->update($data);

        return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diperbaiki!');
    }

    // ====================================================================
    // FITUR BARU: UPLOAD BUKTI PEMBAYARAN OLEH PELANGGAN
    // ====================================================================
    public function uploadPembayaran(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        // Pastikan hanya pengajuan yang sudah "Disetujui" yang bisa bayar
        if ($pengajuan->status !== 'Disetujui') {
            abort(403, 'Anda belum bisa mengunggah pembayaran.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:3072', // Maksimal 3MB
        ], [
            'bukti_pembayaran.required' => 'Anda harus memilih foto bukti pembayaran terlebih dahulu!',
            'bukti_pembayaran.image' => 'File harus berupa foto/gambar.',
        ]);

        // Hapus bukti lama jika pelanggan mengunggah ulang
        if ($pengajuan->bukti_pembayaran) {
            Storage::disk('public')->delete($pengajuan->bukti_pembayaran);
        }

        // Simpan foto bukti pembayaran ke folder storage
        $path = $request->file('bukti_pembayaran')->store('pengajuan/pembayaran', 'public');
        
        $pengajuan->update([
            'bukti_pembayaran' => $path,
            // Otomatis berikan notifikasi ke Admin di kolom catatan
            'catatan_admin' => 'Pelanggan telah mengunggah bukti pembayaran. Silakan periksa dan verifikasi untuk lanjut ke Proses Pemasangan.'
        ]);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi dari admin.');
    }
}