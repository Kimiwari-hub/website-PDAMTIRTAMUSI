<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perbaiki Berkas Pengajuan</h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-10">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Catatan Admin:</h3>
                <p class="text-red-600 bg-red-50 p-4 rounded-xl border-l-4 border-red-500 italic mb-8">"{{ $pengajuan->catatan_admin }}"</p>

                <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Sesuai KTP</label>
                        <input type="text" name="nama_lengkap" value="{{ $pengajuan->nama_lengkap }}" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap Pemasangan</label>
                        <textarea name="alamat_lengkap" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>{{ $pengajuan->alamat_lengkap }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                        <input type="text" name="no_whatsapp" value="{{ $pengajuan->no_whatsapp }}" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto KTP (Opsional)</label>
                            <input type="file" name="ktp" class="w-full bg-white border border-gray-200 rounded-2xl p-4 text-xs">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto KK (Opsional)</label>
                            <input type="file" name="kk" class="w-full bg-white border border-gray-200 rounded-2xl p-4 text-xs">
                        </div>
                    </div>
                    <div class="pt-4 flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-md">Simpan Perubahan</button>
                        <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-4 px-8 rounded-2xl transition-all">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>