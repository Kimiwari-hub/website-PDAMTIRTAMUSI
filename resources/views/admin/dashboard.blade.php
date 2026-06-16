<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Verifikasi - Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <header class="mb-4">
                    <h2 class="text-lg font-medium text-gray-900">Daftar Pengajuan Customer</h2>
                </header>
                
                <form action="{{ url()->current() }}" method="GET" class="mb-4 flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, nama, no WA, atau status..." class="border border-gray-300 rounded-md px-4 py-2 w-full max-w-md text-sm">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">Cari Data</button>
                    @if(request('search'))
                        <a href="{{ url()->current() }}" class="bg-gray-500 text-white px-4 py-2 rounded-md text-sm flex items-center">Reset</a>
                    @endif
                </form>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">No. Resi</th>
                                <th class="p-3 border">Tgl/Nama</th>
                                <th class="p-3 border">Kontak & Alamat</th>
                                <th class="p-3 border">Berkas</th>
                                <th class="p-3 border">Status</th>
                                <th class="p-3 border">Aksi Verifikasi & Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_pengajuan as $item)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-3 border font-mono text-blue-600 font-bold whitespace-nowrap">{{ $item->no_resi ?? '-' }}</td>
                                    <td class="p-3 border">
                                        <strong>{{ $item->nama_lengkap }}</strong><br>
                                        <span class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="p-3 border">
                                        WA: {{ $item->no_whatsapp }}<br>
                                        <span class="text-xs">{{ $item->alamat_lengkap }}</span>
                                    </td>
                                    <td class="p-3 border text-xs space-y-1">
                                        <a href="{{ asset('storage/' . $item->ktp) }}" target="_blank" class="text-blue-600 underline block">Lihat KTP</a>
                                        @if($item->kk)
                                            <a href="{{ asset('storage/' . $item->kk) }}" target="_blank" class="text-indigo-600 underline block">Lihat KK</a>
                                        @endif
                                        @if($item->foto_pemasangan)
                                            <a href="{{ asset('storage/' . $item->foto_pemasangan) }}" target="_blank" class="text-green-600 font-bold underline block">Laporan Selesai</a>
                                        @endif
                                    </td>
                                    <td class="p-3 border font-bold 
                                        @if($item->status == 'Pending') text-yellow-600 
                                        @elseif($item->status == 'Disetujui') text-emerald-600 
                                        @elseif($item->status == 'Proses Pemasangan') text-purple-600
                                        @elseif($item->status == 'Selesai') text-blue-600
                                        @else text-red-600 @endif">
                                        {{ $item->status }}
                                    </td>
                                    <td class="p-3 border bg-gray-50">
                                        @if($item->status === 'Selesai')
                                            <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded block text-center font-bold mb-2">🔒 STATUS DIKUNCI (SELESAI)</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.pengajuan.update', $item->id) }}" enctype="multipart/form-data" class="flex flex-col gap-2 mb-3">
                                                @csrf
                                               <select name="status" class="border-gray-300 rounded text-sm p-1">
                                                    <option value="Pending" {{ $item->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="Disetujui" {{ $item->status == 'Disetujui' ? 'selected' : '' }}>Setujui</option>
                                                    <option value="Proses Pemasangan" {{ $item->status == 'Proses Pemasangan' ? 'selected' : '' }}>Proses Pemasangan</option>
                                                    <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="Ditolak" {{ $item->status == 'Ditolak' ? 'selected' : '' }}>Tolak</option>
                                                </select>
                                                <input type="text" name="catatan_admin" placeholder="Catatan (opsional)" value="{{ $item->catatan_admin }}" class="border-gray-300 rounded text-sm p-1">
                                                <input type="file" name="foto_pemasangan" accept="image/*,application/pdf" class="border-gray-300 bg-white rounded text-xs p-1 w-full" title="Upload Bukti PNG/JPG/PDF">
                                                <button type="submit" class="bg-blue-600 text-white rounded px-2 py-1 text-xs hover:bg-blue-700 font-bold">Simpan Status</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.pengajuan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggan ini dari sistem secara permanen? Data tidak dapat dikembalikan!');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-600 text-white rounded px-2 py-1 text-xs hover:bg-red-700 font-bold">Hapus Pelanggan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-5 text-center text-gray-500">Belum ada data pengajuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $semua_pengajuan->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>