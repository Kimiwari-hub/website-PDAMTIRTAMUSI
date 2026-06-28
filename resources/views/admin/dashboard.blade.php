<x-app-layout>
    <div class="py-12 bg-[#f8fafc] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Bagian Header (Judul & Pencarian) -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Dashboard Verifikasi Admin</h1>
                    <p class="text-gray-500 mt-2 font-medium">Kelola, verifikasi, dan pantau pengajuan sambungan air pelanggan.</p>
                </div>
                
                <!-- Bilah Pencarian Modern -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-96 relative group">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari resi, nama, atau no WA..." 
                        class="w-full pl-12 pr-4 py-3 bg-white border-none shadow-sm rounded-2xl text-sm focus:ring-4 focus:ring-blue-100 transition-all placeholder-gray-400 font-medium text-gray-700">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <!-- Tombol submit tersembunyi, aktif saat tekan Enter -->
                    <button type="submit" class="hidden">Cari</button>
                </form>
            </div>

            <!-- Pesan Sukses/Error (Jika ada) -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-green-700 font-bold text-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-red-700 font-bold text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Kartu Tabel Utama -->
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden pb-4">
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-100">
                                <th class="py-5 px-6 text-xs font-extrabold text-gray-400 uppercase tracking-widest whitespace-nowrap">Pemohon & Resi</th>
                                <th class="py-5 px-6 text-xs font-extrabold text-gray-400 uppercase tracking-widest">Kontak & Alamat</th>
                                <th class="py-5 px-6 text-xs font-extrabold text-gray-400 uppercase tracking-widest text-center">Berkas</th>
                                <th class="py-5 px-6 text-xs font-extrabold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                <th class="py-5 px-6 text-xs font-extrabold text-gray-400 uppercase tracking-widest text-right">Aksi Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($semua_pengajuan as $item)
                                <tr class="hover:bg-blue-50/30 transition-colors group">
                                    
                                    <!-- Pemohon & Resi -->
                                    <td class="py-5 px-6 align-top">
                                        <div class="font-black text-gray-900 text-base mb-1 uppercase">{{ $item->nama_lengkap }}</div>
                                        <div class="text-blue-600 font-mono text-sm font-bold mb-1.5">{{ $item->no_resi }}</div>
                                        <div class="text-[11px] text-gray-400 font-semibold bg-gray-50 inline-block px-2 py-0.5 rounded-md">
                                            Tgl: {{ $item->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </td>
                                    
                                    <!-- Kontak & Alamat -->
                                    <td class="py-5 px-6 align-top">
                                        <div class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-2">
                                            <!-- Ikon WhatsApp Hijau -->
                                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.89-4.443 9.892-9.89.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.732-.976zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                            {{ $item->no_whatsapp }}
                                        </div>
                                        <div class="text-[13px] text-gray-500 leading-relaxed max-w-xs font-medium">
                                            {{ $item->alamat_lengkap }}
                                        </div>
                                    </td>
                                    
                                    <!-- Berkas -->
                                    <td class="py-5 px-6 align-top text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            @if($item->ktp)
                                                <a href="{{ asset('storage/'.$item->ktp) }}" target="_blank" class="w-20 inline-flex justify-center items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-black uppercase tracking-wide rounded-md hover:bg-gray-200 transition shadow-sm">
                                                    KTP
                                                </a>
                                            @endif
                                            @if($item->kk)
                                                <a href="{{ asset('storage/'.$item->kk) }}" target="_blank" class="w-20 inline-flex justify-center items-center gap-1 px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-black uppercase tracking-wide rounded-md hover:bg-gray-200 transition shadow-sm">
                                                    KK
                                                </a>
                                            @endif
                                            @if(!$item->ktp && !$item->kk)
                                                <span class="text-xs text-red-400 italic">Kosong</span>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Status & Catatan -->
                                    <td class="py-5 px-6 align-top text-center">
                                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest inline-block shadow-sm
                                            @if($item->status == 'Pending') bg-orange-100 text-orange-600 
                                            @elseif($item->status == 'Disetujui') bg-green-100 text-green-600 
                                            @elseif($item->status == 'Proses Pemasangan') bg-purple-100 text-purple-700
                                            @elseif($item->status == 'Selesai') bg-blue-100 text-blue-700 
                                            @else bg-red-100 text-red-600 @endif">
                                            {{ $item->status }}
                                        </span>
                                        
                                        @if($item->catatan_admin)
                                        <div class="mt-3 text-[11px] bg-gray-50 text-gray-600 p-2.5 rounded-lg border border-gray-100 text-left font-medium">
                                            <span class="font-bold block text-gray-400 mb-0.5">Catatan:</span>
                                            "{{ Str::limit($item->catatan_admin, 45) }}"
                                        </div>
                                        @endif
                                    </td>
                                    
                                    <!-- Aksi dengan Alpine JS untuk Modal -->
                                    <td class="py-5 px-6 align-top" x-data="{ modalOpen: false, statusVal: '{{ $item->status }}' }">
                                        <div class="flex flex-col items-end gap-2">
                                            
                                            <!-- Tombol Buka Modal -->
                                            <button @click="modalOpen = true" type="button" class="inline-flex items-center justify-center bg-gray-900 hover:bg-blue-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg w-28">
                                                Verifikasi
                                            </button>
                                            
                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('admin.pengajuan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengajuan dari {{ $item->nama_lengkap }} secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center bg-white border border-red-200 hover:bg-red-50 text-red-600 text-xs font-bold px-4 py-2 rounded-xl transition-colors w-28">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <!-- ================= MODAL KELOLA ================= -->
                                        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-[99] overflow-y-auto">
                                            <!-- Latar Gelap -->
                                            <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
                                            
                                            <!-- Kotak Modal -->
                                            <div x-show="modalOpen" x-transition.scale.origin.center class="relative min-h-screen flex items-center justify-center p-4">
                                                <div @click.away="modalOpen = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden text-left">
                                                    
                                                    <div class="flex justify-between items-center px-6 py-4 bg-gray-50 border-b border-gray-100">
                                                        <h3 class="text-xl font-black text-gray-900">Kelola Pengajuan</h3>
                                                        <button @click="modalOpen = false" class="text-gray-400 hover:text-red-500 transition">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>

                                                    <form action="{{ route('admin.pengajuan.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                                                        @csrf
                                                        
                                                        <div class="mb-5 bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                                                            <p class="text-xs text-blue-500 uppercase font-black tracking-wider mb-1">Data Pemohon</p>
                                                            <p class="text-lg font-black text-blue-900 uppercase">{{ $item->nama_lengkap }}</p>
                                                            <p class="text-sm font-bold text-gray-600">{{ $item->no_resi }}</p>
                                                        </div>

                                                        <!-- Pilih Status -->
                                                        <div class="mb-5">
                                                            <label class="block text-sm font-extrabold text-gray-700 mb-2">Perbarui Status</label>
                                                            <select name="status" x-model="statusVal" class="w-full bg-gray-50 border-gray-200 rounded-xl p-3.5 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-600 transition outline-none">
                                                                <option value="Pending">Pending / Menunggu</option>
                                                                <option value="Disetujui">Disetujui / Persiapan</option>
                                                                <option value="Proses Pemasangan">Proses Pemasangan</option>
                                                                <option value="Selesai">Selesai / Berhasil</option>
                                                                <option value="Ditolak">Ditolak</option>
                                                            </select>
                                                        </div>

                                                        <!-- Input File Bukti Selesai (Otomatis muncul jika status "Selesai") -->
                                                        <div x-show="statusVal === 'Selesai'" x-transition class="mb-5 bg-green-50 p-4 rounded-2xl border border-green-200">
                                                            <label class="block text-sm font-extrabold text-green-800 mb-2">Unggah Bukti Pemasangan (Opsional)</label>
                                                            <input type="file" name="foto_pemasangan" class="w-full bg-white border border-dashed border-green-300 rounded-xl p-3 text-xs font-bold text-gray-600 focus:ring-green-600">
                                                        </div>

                                                        <!-- Catatan -->
                                                        <div class="mb-8">
                                                            <label class="block text-sm font-extrabold text-gray-700 mb-2">Catatan untuk Pelanggan (Opsional)</label>
                                                            <textarea name="catatan_admin" rows="3" class="w-full bg-gray-50 border-gray-200 rounded-xl p-3.5 text-sm font-medium focus:ring-2 focus:ring-blue-600 transition outline-none" placeholder="Berikan alasan penolakan, instruksi, atau keterangan...">{{ $item->catatan_admin }}</textarea>
                                                        </div>

                                                        <!-- Tombol Simpan -->
                                                        <div class="flex gap-3">
                                                            <button type="button" @click="modalOpen = false" class="w-1/3 px-4 py-3.5 bg-gray-100 text-gray-700 font-black rounded-xl hover:bg-gray-200 transition">Batal</button>
                                                            <button type="submit" class="w-2/3 px-4 py-3.5 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ================= END MODAL ================= -->

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-20 px-6 text-center bg-gray-50/50">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mb-6 shadow-sm border border-gray-100">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                            </div>
                                            <h3 class="text-xl font-black text-gray-900">Belum ada pengajuan masuk</h3>
                                            <p class="text-gray-500 font-medium mt-2">Data pengajuan dari customer akan otomatis muncul di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($semua_pengajuan->hasPages())
                <div class="p-6 border-t border-gray-100 mt-4">
                    {{ $semua_pengajuan->links() }}
                </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>