<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;

class AdminController extends Controller
{
    public function index()
    {
        // Tolak jika yang mencoba masuk bukan admin
        if(auth()->user()->role !== 'admin') abort(403, 'Akses Ditolak! Anda bukan Admin.');

        // Ambil SEMUA data pengajuan dari terbaru ke terlama
        $semua_pengajuan = Pengajuan::latest()->get();
        return view('admin.dashboard', compact('semua_pengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        if(auth()->user()->role !== 'admin') abort(403);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ]);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }
}