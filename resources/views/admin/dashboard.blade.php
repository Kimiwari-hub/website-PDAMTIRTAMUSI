<x-app-layout>
    <!-- Background khusus admin: Slate-50 memberi kesan dashboard aplikasi profesional -->
    <div class="py-8 bg-slate-50 min-h-screen font-sans">
        
        <!-- Max-width diubah lebih lebar (85rem) agar data leluasa -->
        <div class="max-w-[85rem] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- HEADER DASHBOARD -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Verifikasi</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Sistem Pengelolaan Pemasangan Sambungan Air Baru</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col items-end mr-2">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Waktu Server</span>
                        <span class="text-sm font-semibold text-slate-700">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- WIDGET ANALITIK (OVERVIEW CARDS) -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
                
                <!-- Card 1: Total Pengajuan -->
                <div class="flex flex-col bg-white border border-slate-200 shadow-sm rounded-2xl hover:shadow-md transition-shadow">
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Pengajuan</p>
                            <h3 class="text-3xl font-black text-slate-800">{{ $semua_pengajuan->total() }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Perlu Verifikasi (Warning) -->
                <div class="flex flex-col bg-white border border-slate-200 shadow-sm rounded-2xl hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-orange-500"></div>
                    <div class="p-5 flex justify-between items-center pl-6">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Menunggu Verifikasi</p>
                            <h3 class="text-3xl font-black text-slate-800">
                                <span class="text-orange-600">Cek</span>
                            </h3>
                        </div>
                        <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center border border-orange-100">
                            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Proses Pemasangan -->
                <div class="flex flex-col bg-white border border-slate-200 shadow-sm rounded-2xl hover:shadow-md transition-shadow">
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Sedang Diproses</p>
                            <h3 class="text-3xl font-black text-slate-800 text-purple-600">Aktif</h3>
                        </div>
                        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center border border-purple-100">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Selesai -->
                <div class="flex flex-col bg-white border border-slate-200 shadow-sm rounded-2xl hover:shadow-md transition-shadow">
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Telah Selesai</p>
                            <h3 class="text-3xl font-black text-slate-800 text-green-600">Data</h3>
                        </div>
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center border border-green-100">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Pesan Sukses/Error -->
            @if(session('success'))
                <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- TABEL UTAMA (MODERN SAAS LAYOUT) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                
                <!-- TOOLBAR (Search & Filters) -->
                <div class="px-6 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white">
                    <div class="flex items-center gap-3">
                        <h2 class="text-lg font-bold text-slate-800">Daftar Pengajuan</h2>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-xs font-bold rounded-full border border-slate-200">{{ $semua_pengajuan->total() }} Data</span>
                    </div>

                    <!-- Kolom Pencarian & Aksi -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Resi / Nama..." 
                                class="block w-full sm:w-72 pl-10 pr-3 py-2 border border-slate-300 rounded-xl text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors bg-slate-50 focus:bg-white">
                        </form>
                        
                        <!-- Tombol Filter (UI Only) -->
                        <button class="inline-flex justify-center items-center gap-2 px-4 py-2 bg-white border border-slate-300 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            Filter
                        </button>
                    </div>
                </div>

                <!-- AREA TABEL -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Pemohon / No. Resi</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Informasi Kontak</th>
                                <th scope="col" class="px-6 py-3.5 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Dokumen</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Status & Waktu</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($semua_pengajuan as $item)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    
                                    <!-- Pemohon -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 rounded-full bg-blue-100 flex items-center justify-center border border-blue-200">
                                                <span class="text-blue-700 font-bold text-sm">{{ substr($item->nama_lengkap, 0, 2) }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-slate-900 uppercase">{{ $item->nama_lengkap }}</div>
                                                <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $item->no_resi }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Kontak -->
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-slate-700 flex items-center gap-1.5 font-semibold mb-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.89-4.443 9.892-9.89.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.732-.976zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                            {{ $item->no_whatsapp }}
                                        </div>
                                        <div class="text-xs text-slate-500 line-clamp-2 max-w-[200px]" title="{{ $item->alamat_lengkap }}">
                                            {{ $item->alamat_lengkap }}
                                        </div>
                                    </td>
                                    
                                    <!-- Dokumen (Termasuk Bukti Pembayaran) -->
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($item->ktp)
                                                <a href="{{ asset('storage/'.$item->ktp) }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold rounded border border-slate-200 transition-colors" title="Lihat KTP">KTP</a>
                                            @endif
                                            @if($item->kk)
                                                <a href="{{ asset('storage/'.$item->kk) }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold rounded border border-slate-200 transition-colors" title="Lihat KK">KK</a>
                                            @endif
                                            @if($item->bukti_pembayaran)
                                                <a href="{{ asset('storage/'.$item->bukti_pembayaran) }}" target="_blank" class="px-2.5 py-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[10px] font-bold rounded border border-emerald-200 transition-colors shadow-sm" title="Lihat Bukti Bayar">BAYAR</a>
                                            @endif
                                            @if(!$item->ktp && !$item->kk && !$item->bukti_pembayaran)
                                                <span class="text-xs text-rose-400 italic font-medium">Tidak ada berkas</span>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Status -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border
                                            @if($item->status == 'Pending') bg-amber-50 text-amber-700 border-amber-200 
                                            @elseif($item->status == 'Disetujui') bg-emerald-50 text-emerald-700 border-emerald-200
                                            @elseif($item->status == 'Proses Pemasangan') bg-indigo-50 text-indigo-700 border-indigo-200
                                            @elseif($item->status == 'Selesai') bg-blue-50 text-blue-700 border-blue-200
                                            @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                            
                                            <!-- Dot indicator -->
                                            <span class="w-1.5 h-1.5 rounded-full 
                                                @if($item->status == 'Pending') bg-amber-500 
                                                @elseif($item->status == 'Disetujui') bg-emerald-500
                                                @elseif($item->status == 'Proses Pemasangan') bg-indigo-500
                                                @elseif($item->status == 'Selesai') bg-blue-500
                                                @else bg-rose-500 @endif">
                                            </span>
                                            {{ $item->status }}
                                        </span>
                                        <div class="text-[11px] text-slate-400 mt-1.5 font-medium">
                                            Dibuat: {{ $item->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    
                                    <!-- Actions (Modal Data tersemat di sini) -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium" x-data="{ modalOpen: false, statusVal: '{{ $item->status }}' }">
                                        
                                        <div class="flex items-center justify-end gap-2">
                                            <button @click="modalOpen = true" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-white border border-slate-300 text-slate-700 hover:text-blue-600 hover:border-blue-400 hover:bg-blue-50 text-xs font-bold rounded-lg transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                Review
                                            </button>
                                            
                                            <form action="{{ route('admin.pengajuan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Tindakan ini tidak bisa dibatalkan. Hapus pengajuan {{ $item->nama_lengkap }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center px-2 py-1.5 bg-white border border-slate-300 text-slate-400 hover:text-rose-600 hover:border-rose-300 hover:bg-rose-50 rounded-lg transition-all shadow-sm" title="Hapus Data">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- MODAL VERIFIKASI (Tampil di atas layar) -->
                                        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto">
                                            <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
                                            
                                            <div x-show="modalOpen" x-transition.scale.origin.center class="relative min-h-screen flex items-center justify-center p-4">
                                                <div @click.away="modalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden text-left border border-slate-100">
                                                    
                                                    <!-- Modal Header -->
                                                    <div class="flex justify-between items-center px-6 py-4 border-b border-slate-100 bg-white">
                                                        <div>
                                                            <h3 class="text-lg font-black text-slate-800">Verifikasi Berkas</h3>
                                                            <p class="text-xs font-mono text-slate-500 mt-0.5">ID: {{ $item->no_resi }}</p>
                                                        </div>
                                                        <button @click="modalOpen = false" class="text-slate-400 hover:text-rose-500 hover:bg-rose-50 p-2 rounded-xl transition-colors">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>

                                                    <!-- Modal Body Form -->
                                                    <form action="{{ route('admin.pengajuan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="p-6 space-y-5 bg-slate-50/50">
                                                            
                                                            <!-- Info Pemohon Ringkas -->
                                                            <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                                                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm border border-blue-100">
                                                                    {{ substr($item->nama_lengkap, 0, 2) }}
                                                                </div>
                                                                <div>
                                                                    <p class="text-sm font-bold text-slate-800 uppercase">{{ $item->nama_lengkap }}</p>
                                                                    <p class="text-xs text-slate-500">{{ $item->no_whatsapp }}</p>
                                                                </div>
                                                            </div>

                                                            <!-- Update Status -->
                                                            <div>
                                                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Tindakan Verifikasi</label>
                                                                <select name="status" x-model="statusVal" class="w-full bg-white border-slate-300 rounded-xl p-3 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                                                                    <option value="Pending">Tetap Pending</option>
                                                                    <option value="Disetujui">Setujui Berkas</option>
                                                                    <option value="Proses Pemasangan">Kirim Teknisi (Proses)</option>
                                                                    <option value="Selesai">Tandai Selesai</option>
                                                                    <option value="Ditolak">Tolak Pengajuan</option>
                                                                </select>
                                                            </div>

                                                            <!-- Upload Bukti (Hanya jika Selesai) -->
                                                            <div x-show="statusVal === 'Selesai'" x-transition class="p-4 bg-blue-50 rounded-xl border border-blue-100">
                                                                <label class="block text-sm font-bold text-blue-800 mb-1.5">Upload Bukti Pekerjaan</label>
                                                                <input type="file" name="foto_pemasangan" class="w-full bg-white border border-dashed border-blue-300 rounded-lg p-2 text-xs text-slate-600 focus:ring-blue-500">
                                                            </div>

                                                            <!-- Catatan Admin -->
                                                            <div>
                                                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Catatan untuk Pelanggan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                                                                <textarea name="catatan_admin" rows="3" class="w-full bg-white border-slate-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Contoh: KTP kurang jelas, atau jadwal pemasangan hari rabu...">{{ $item->catatan_admin }}</textarea>
                                                            </div>
                                                        </div>

                                                        <!-- Modal Footer -->
                                                        <div class="px-6 py-4 border-t border-slate-100 bg-white flex justify-end gap-3">
                                                            <button type="button" @click="modalOpen = false" class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 transition-colors">Batal</button>
                                                            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-200 transition-all">Simpan & Perbarui</button>
                                                        </div>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <!-- EMPTY STATE SAAS STYLE -->
                                <tr>
                                    <td colspan="5" class="px-6 py-24 text-center bg-white">
                                        <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                            <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mb-4 border border-slate-100 shadow-inner">
                                                <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                            </div>
                                            <h3 class="text-lg font-black text-slate-800">Inbox Bersih!</h3>
                                            <p class="text-sm text-slate-500 font-medium mt-1 mb-6 text-center">Belum ada pengajuan pemasangan baru dari pelanggan saat ini. Waktunya istirahat sejenak.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Footer -->
                @if($semua_pengajuan->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $semua_pengajuan->links() }}
                </div>
                @endif
                
            </div>
            
            <div class="mt-8 text-center text-xs font-semibold text-slate-400">
                &copy; {{ date('Y') }} PDAM Tirta Musi Palembang. Hak Cipta Dilindungi.
            </div>

        </div>
    </div>
</x-app-layout>