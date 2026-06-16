<x-app-layout>
    <div x-data="{ tab: 'pengajuan' }" class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h1 class="text-3xl font-black text-gray-900 leading-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="text-gray-500 mt-2 font-medium">Lengkapi pengajuan sambungan baru atau pantau status permohonan Anda.</p>
            </div>

            <div class="flex space-x-8 border-b border-gray-200 mb-10">
                <button @click="tab = 'pengajuan'" 
                    :class="tab === 'pengajuan' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-400 hover:text-gray-600'"
                    class="pb-4 px-2 font-bold text-sm transition-all border-b-4 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Pengajuan Baru
                </button>
                <button @click="tab = 'status'" 
                    :class="tab === 'status' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-400 hover:text-gray-600'"
                    class="pb-4 px-2 font-bold text-sm transition-all border-b-4 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Status Pengajuan
                </button>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-10">
                
                <div x-show="tab === 'pengajuan'" x-transition>
                    <h3 class="text-xl font-bold text-gray-900 mb-8 flex items-center gap-3">
                        <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                        Formulir Pemasangan Sambungan Baru
                    </h3>
                    
                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Sesuai KTP</label>
                                <input type="text" name="nama_lengkap" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600 focus:border-blue-600" required>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap Pemasangan</label>
                                <textarea name="alamat_lengkap" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required></textarea>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                                <input type="text" name="no_whatsapp" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
                            </div>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Foto KTP</label>
                                    <input type="file" name="ktp" class="w-full bg-white border border-dashed border-gray-300 rounded-2xl p-4 text-xs" required>
                                </div>
                                <div class="mt-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Foto Kartu Keluarga (KK)</label>
                                    <input type="file" name="kk" class="w-full bg-white border border-dashed border-gray-300 rounded-2xl p-4 text-xs" required>
                            </div>
                            </div>
                        </div>
                        
                        <div class="md:col-span-2 pt-6">
                            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-12 rounded-2xl shadow-lg shadow-blue-200 transition-all">
                                Kirim Pengajuan Sekarang
                            </button>
                        </div>
                    </form>
                </div>

<div x-show="tab === 'status'" x-transition style="display:none">
                    <h3 class="text-xl font-bold text-gray-900 mb-8">Riwayat & Status Pengajuan</h3>
                    <div class="overflow-x-auto rounded-2xl border border-gray-100">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">No. Resi</th>
                                    <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Data Pengajuan</th>
                                    <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Alamat Pemasangan</th>
                                    <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                    <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Catatan & Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($riwayat as $item)
                                <tr class="hover:bg-gray-50/50 transition pt-2 align-top">
                                    
                                    <td class="p-5 text-sm font-bold text-blue-600 font-mono whitespace-nowrap">
                                        {{ $item->no_resi ?? '-' }}
                                    </td>
                                    
                                    <td class="p-5 text-sm text-gray-600">
                                        <strong class="text-gray-900">{{ $item->nama_lengkap }}</strong><br>
                                        <span class="text-xs">WA: {{ $item->no_whatsapp }}</span><br>
                                        <span class="text-[11px] text-gray-400">Tgl: {{ $item->created_at->format('d/m/Y') }}</span>
                                    </td>
                                    
                                    <td class="p-5 text-sm font-medium text-gray-900">
                                        {{ $item->alamat_lengkap }}
                                    </td>
                                    
                                    <td class="p-5 text-center">
                                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest inline-block
                                            @if($item->status == 'Pending') bg-orange-100 text-orange-600 
                                            @elseif($item->status == 'Disetujui') bg-green-100 text-green-600 
                                            @elseif($item->status == 'Proses Pemasangan') bg-purple-100 text-purple-700
                                            @elseif($item->status == 'Selesai') bg-blue-100 text-blue-700 
                                            @else bg-red-100 text-red-600 @endif">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <td class="p-5 text-sm text-gray-600 italic">
                                        @if($item->catatan_admin)
                                            <span class="text-gray-800 bg-gray-100 px-2 py-1 rounded text-xs block border-l-4 border-blue-500 mb-2">
                                                "{{ $item->catatan_admin }}"
                                            </span>
                                            
                                            @if($item->status == 'Pending')
                                                <a href="{{ route('pengajuan.edit', $item->id) }}" class="inline-block bg-orange-500 text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-orange-600 shadow-sm transition mb-2">
                                                    Perbaiki Berkas
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-gray-400 text-xs block mb-2">- Tidak ada catatan -</span>
                                        @endif

                                        @if($item->foto_pemasangan)
                                            <a href="{{ asset('storage/' . $item->foto_pemasangan) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-bold border border-blue-200 transition mt-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                Lihat Berkas Selesai
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>