<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;

class PemimpinController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->role !== 'pemimpin') abort(403);

        $search = $request->input('search');

        // 1. Ambil HANYA data pengajuan yang statusnya 'Selesai' untuk tabel laporan
        $laporan_selesai = Pengajuan::query()
            ->where('status', 'Selesai')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('no_resi', 'like', "%{$search}%")
                      ->orWhere('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('no_whatsapp', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        // 2. LOGIKA GRAFIK BULANAN (Menghitung pendaftaran per bulan berjalan)
        $counts = array_fill(0, 12, 0); // Array berisi 12 angka nol untuk Jan-Des
        
        $semua_registrasi = Pengajuan::select('created_at')->get();
        foreach($semua_registrasi as $p) {
            $monthIndex = (int)$p->created_at->format('m') - 1; // Mendapatkan index 0-11
            $counts[$monthIndex]++;
        }

        // Kirim data array statistik bulanan ke view
        $data_grafik = json_encode($counts);

        return view('pemimpin.dashboard', compact('laporan_selesai', 'data_grafik'));
    }
}