<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Verifikasi - Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <header class="mb-4">
                    <h2 class="text-lg font-medium text-gray-900">Daftar Pengajuan Customer</h2>
                </header>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">Tgl/Nama</th>
                                <th class="p-3 border">Kontak & Alamat</th>
                                <th class="p-3 border">Dokumen (KTP)</th>
                                <th class="p-3 border">Status</th>
                                <th class="p-3 border">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semua_pengajuan as $item)
                                <tr class="border-b">
                                    <td class="p-3 border">
                                        <strong>{{ $item->nama_lengkap }}</strong><br>
                                        <span class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="p-3 border">
                                        WA: {{ $item->no_whatsapp }}<br>
                                        <span class="text-xs">{{ $item->alamat_lengkap }}</span>
                                    </td>
                                    <td class="p-3 border">
                                        <a href="{{ asset('storage/' . $item->ktp) }}" target="_blank" class="text-blue-600 underline">Lihat KTP</a>
                                    </td>
                                    <td class="p-3 border font-bold 
                                        @if($item->status == 'Pending') text-yellow-600 
                                        @elseif($item->status == 'Disetujui') text-green-600 
                                        @else text-red-600 @endif">
                                        {{ $item->status }}
                                    </td>
                                    <td class="p-3 border bg-gray-50">
                                        <form method="POST" action="{{ route('admin.pengajuan.update', $item->id) }}" class="flex flex-col gap-2">
                                            @csrf
                                            <select name="status" class="border-gray-300 rounded text-sm p-1">
                                                <option value="Pending" {{ $item->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Disetujui" {{ $item->status == 'Disetujui' ? 'selected' : '' }}>Setujui</option>
                                                <option value="Ditolak" {{ $item->status == 'Ditolak' ? 'selected' : '' }}>Tolak</option>
                                            </select>
                                            <input type="text" name="catatan_admin" placeholder="Catatan (opsional)" value="{{ $item->catatan_admin }}" class="border-gray-300 rounded text-sm p-1">
                                            <button type="submit" class="bg-blue-600 text-white rounded px-2 py-1 text-xs hover:bg-blue-700">Simpan Status</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center text-gray-500">Belum ada data pengajuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>