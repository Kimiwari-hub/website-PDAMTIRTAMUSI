<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 leading-tight">Perbaiki Berkas Pengajuan</h1>
                    <p class="text-gray-500 mt-2 font-medium">No. Resi: <span class="text-blue-600 font-mono font-bold">{{ $pengajuan->no_resi }}</span></p>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 hover:bg-gray-300 font-bold py-2 px-6 rounded-xl transition">
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-10">
                <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-6 mb-8">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Sesuai KTP</label>
                            <input type="text" name="nama_lengkap" value="{{ $pengajuan->nama_lengkap }}" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap Pemasangan</label>
                            <textarea name="alamat_lengkap" rows="3" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>{{ $pengajuan->alamat_lengkap }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                            <input type="text" name="no_whatsapp" value="{{ $pengajuan->no_whatsapp }}" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
                        </div>
                    </div>

                    <div class="p-6 bg-orange-50 border border-orange-100 rounded-2xl mb-8">
                        <h4 class="font-bold text-orange-800 mb-2">Pembaruan Dokumen (Opsional)</h4>
                        <p class="text-sm text-orange-600 mb-4">Biarkan bagian ini <strong>kosong</strong> jika Anda tidak ingin mengubah foto KTP atau KK yang sudah diunggah sebelumnya.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto KTP</label>
                                <input type="file" name="ktp" class="w-full bg-white border border-dashed border-gray-300 rounded-2xl p-4 text-xs">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto KK</label>
                                <input type="file" name="kk" class="w-full bg-white border border-dashed border-gray-300 rounded-2xl p-4 text-xs">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-12 rounded-2xl shadow-lg transition-all">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>