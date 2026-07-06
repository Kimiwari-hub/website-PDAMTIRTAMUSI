<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Midtrans\Config;
use Midtrans\Snap;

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

        if ($pengajuan->status === 'Ditolak') {
            $data['status'] = 'Pending';
        }

        $pengajuan->update($data);

        return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diperbaiki!');
    }

    // ====================================================================
    // FITUR MIDTRANS (AMBIL QRIS)
    // ====================================================================
public function getSnapToken(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);
        $request->validate(['tipe_bangunan' => 'required|in:Rumah,Ruko']);

        $harga = $request->tipe_bangunan == 'Rumah' ? 1500000 : 2500000;

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false; 
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $params = [
                'transaction_details' => [
                    'order_id' => $pengajuan->no_resi . '-' . time(),
                    'gross_amount' => $harga,
                ],
                'customer_details' => [
                    'first_name' => $pengajuan->nama_lengkap,
                    'phone' => $pengajuan->no_whatsapp,
                ],
                'enabled_payments' => ['gopay', 'shopeepay', 'other_qris']
            ];

            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken]);
            
        } catch (\Exception $e) {
            // Jika gagal, berikan respon error yang jelas agar tidak crash
            return response()->json(['error' => 'Gagal terhubung ke Midtrans: ' . $e->getMessage()], 500);
        }
    }
    // ====================================================================
    // UPLOAD SCREENSHOT (MANUAL)
    // ====================================================================
    public function uploadPembayaran(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'Disetujui') {
            abort(403, 'Anda belum bisa mengunggah pembayaran.');
        }

        $request->validate([
            'tipe_bangunan' => 'required|in:Rumah,Ruko',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:3072', 
        ], [
            'tipe_bangunan.required' => 'Pilih tipe bangunan terlebih dahulu!',
            'bukti_pembayaran.required' => 'Anda harus mengunggah screenshot bukti pembayaran!',
        ]);

        if ($pengajuan->bukti_pembayaran) {
            Storage::disk('public')->delete($pengajuan->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('pengajuan/pembayaran', 'public');
        
        $pengajuan->update([
            'tipe_bangunan' => $request->tipe_bangunan,
            'bukti_pembayaran' => $path,
            'catatan_admin' => 'Pelanggan telah membayar via QRIS dan mengunggah Screenshot (Tipe: '.$request->tipe_bangunan.'). Silakan periksa buktinya.'
        ]);

        return redirect()->back()->with('success', 'Screenshot bukti berhasil diunggah! Mohon tunggu verifikasi admin.');
    }
}