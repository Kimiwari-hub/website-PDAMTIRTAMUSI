<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Pemasangan & Statistik') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-6 sm:p-10 bg-white shadow-sm sm:rounded-[2rem] border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-600 rounded-full inline-block"></span>
                    Grafik Pendaftaran Pemasangan Air Bulanan (2026)
                </h3>
                <p class="text-xs text-gray-400 mb-6">Memantau total volume pendaftaran pelanggan masuk per bulan.</p>
                <div class="w-full h-64">
                    <canvas id="pendaftaranChart"></canvas>
                </div>
            </div>

            <div class="p-6 sm:p-10 bg-white shadow-sm sm:rounded-[2rem] border border-gray-100">
                <header class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-2 h-6 bg-blue-600 rounded-full inline-block"></span>
                            Data Pemasangan Selesai
                        </h2>
                    </div>
                </header>
                
                <form action="{{ url()->current() }}" method="GET" class="mb-6 flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, nama, atau no WA..." class="border border-gray-200 rounded-xl px-4 py-2.5 w-full max-w-md text-sm bg-gray-50">
                    <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 shadow-md text-sm">Cari</button>
                    @if(request('search'))
                        <a href="{{ url()->current() }}" class="bg-gray-100 text-gray-600 font-bold px-6 py-2.5 rounded-xl hover:bg-gray-200 text-sm flex items-center">Reset</a>
                    @endif
                </form>
                
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="p-4 font-bold text-gray-500 text-xs">No. Resi</th>
                                <th class="p-4 font-bold text-gray-500 text-xs">Pelanggan</th>
                                <th class="p-4 font-bold text-gray-500 text-xs">Alamat & Kontak</th>
                                <th class="p-4 font-bold text-gray-500 text-xs">Dokumen Laporan</th>
                                <th class="p-4 font-bold text-gray-500 text-xs text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($laporan_selesai as $item)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-4 font-mono text-blue-600 font-bold whitespace-nowrap">{{ $item->no_resi }}</td>
                                    <td class="p-4">
                                        <strong class="text-gray-900">{{ $item->nama_lengkap }}</strong><br>
                                        <span class="text-xs text-gray-400">Tgl: {{ $item->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="p-4 text-gray-600">
                                        {{ $item->alamat_lengkap }}<br>
                                        <span class="text-xs font-medium">WA: {{ $item->no_whatsapp }}</span>
                                    </td>
                                    <td class="p-4">
                                        @if($item->foto_pemasangan)
                                            <a href="{{ asset('storage/' . $item->foto_pemasangan) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-bold underline">
                                                Buka Berkas Laporan
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Belum diupload</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-black tracking-widest">SELESAI</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400 font-medium">Belum ada laporan pemasangan yang selesai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">{{ $laporan_selesai->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('pendaftaranChart').getContext('2d');
        const dataPendaftaran = {!! $data_grafik !!}; // Ambil array data dari Controller
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Pendaftaran Pelanggan Baru',
                    data: dataPendaftaran,
                    backgroundColor: 'rgba(79, 70, 229, 0.6)', // Indigo soft
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    </script>
</x-app-layout>