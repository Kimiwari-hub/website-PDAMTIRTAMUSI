<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->role !== 'admin') abort(403);

        $search = $request->input('search');

        $semua_pengajuan = Pengajuan::query()
            ->when($search, function ($query, $search) {
                return $query->where('no_resi', 'like', "%{$search}%")
                             ->orWhere('nama_lengkap', 'like', "%{$search}%")
                             ->orWhere('no_whatsapp', 'like', "%{$search}%")
                             ->orWhere('status', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('semua_pengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        if(auth()->user()->role !== 'admin') abort(403);

        $pengajuan = Pengajuan::findOrFail($id);
        
        // PROTEKSI: Jika sudah selesai, tidak bisa diotak-atik lagi
        if ($pengajuan->status === 'Selesai') {
            return redirect()->back()->with('error', 'Pengajuan yang telah Selesai tidak dapat diubah lagi!');
        }

        $request->validate([
            // Izinkan PDF dan Gambar gambar untuk dokumen laporan akhir
            'foto_pemasangan' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120', 
        ]);

        $data = [
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ];

        if ($request->hasFile('foto_pemasangan')) {
            if($pengajuan->foto_pemasangan) Storage::disk('public')->delete($pengajuan->foto_pemasangan);
            $fotoPath = $request->file('foto_pemasangan')->store('pengajuan/foto_selesai', 'public');
            $data['foto_pemasangan'] = $fotoPath;
        }

        $pengajuan->update($data);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if(auth()->user()->role !== 'admin') abort(403);

        $pengajuan = Pengajuan::findOrFail($id);
        
        // Hapus file fisik agar storage tidak penuh
        if($pengajuan->ktp) Storage::disk('public')->delete($pengajuan->ktp);
        if($pengajuan->kk) Storage::disk('public')->delete($pengajuan->kk);
        if($pengajuan->foto_pemasangan) Storage::disk('public')->delete($pengajuan->foto_pemasangan);

        $pengajuan->delete();

        return redirect()->back()->with('success', 'Data pelanggan berhasil dihapus secara permanen dari sistem!');
    }
}