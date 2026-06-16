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
            'kk' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validation KK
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

        // Hanya boleh edit jika statusnya Pending dan diberi catatan oleh admin
        if ($pengajuan->status !== 'Pending' || !$pengajuan->catatan_admin) {
            abort(403, 'Akses ditolak. Pengajuan tidak dapat diedit.');
        }

        return view('pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'Pending' || !$pengajuan->catatan_admin) {
            abort(403);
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

        $pengajuan->update($data);

        return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diperbaiki!');
    }
}