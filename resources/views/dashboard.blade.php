<x-app-layout>
    <div x-data="{ tab: 'pengajuan' }" class="py-12 bg-gray-50 min-h-screen relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h1 class="text-3xl font-black text-gray-900 leading-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="text-gray-500 mt-2 font-medium">Lengkapi pengajuan sambungan baru atau pantau status permohonan Anda.</p>
            </div>

            <!-- ================= NOTIFIKASI BERHASIL / ERROR ================= -->
            @if(session('success'))
                <div class="mb-8 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm flex items-center gap-3">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-green-800 font-bold text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold text-red-800 text-sm">Gagal mengunggah data:</span>
                    </div>
                    <ul class="list-disc list-inside text-red-700 font-medium text-xs ml-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- ================= END NOTIFIKASI ================= -->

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
                
                <!-- TAB 1: PENGAJUAN BARU -->
                <div x-show="tab === 'pengajuan'" x-transition>
                    <h3 class="text-xl font-bold text-gray-900 mb-8 flex items-center gap-3">
                        <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                        Formulir Pemasangan Sambungan Baru
                    </h3>
                    
                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="formPengajuan" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap Sesuai KTP</label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600 focus:border-blue-600" required>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap Pemasangan</label>
                                <textarea name="alamat_lengkap" id="alamat_lengkap" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required></textarea>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                                <input type="text" name="no_whatsapp" id="no_whatsapp" class="w-full bg-gray-50 border-gray-200 rounded-2xl p-4 text-sm focus:ring-blue-600" required>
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
                            <button type="button" id="btnPreviewSurat" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-12 rounded-2xl shadow-lg shadow-blue-200 transition-all">
                                Kirim Pengajuan Sekarang
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: STATUS PENGAJUAN -->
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
                                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest inline-block shadow-sm
                                            @if($item->status == 'Pending') bg-orange-100 text-orange-600 
                                            @elseif($item->status == 'Disetujui') bg-green-100 text-green-600 
                                            @elseif($item->status == 'Proses Pemasangan') bg-purple-100 text-purple-700
                                            @elseif($item->status == 'Selesai') bg-blue-100 text-blue-700 
                                            @else bg-red-100 text-red-600 @endif">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    
                                    <td class="p-5 text-sm text-gray-600 italic align-top">
                                        
                                        <!-- 1. Tampilkan Catatan Admin (Jika ada) -->
                                        @if($item->catatan_admin)
                                            <span class="text-gray-800 bg-gray-100 px-2 py-1 rounded text-xs block border-l-4 border-blue-500 mb-2 font-medium">
                                                "{{ $item->catatan_admin }}"
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs block mb-2">- Tidak ada catatan -</span>
                                        @endif

                                        <!-- 2. Tombol Edit (Muncul jika Pending ATAU Ditolak) -->
                                        @if($item->status == 'Pending' || $item->status == 'Ditolak')
                                            <a href="{{ route('pengajuan.edit', $item->id) }}" class="inline-flex justify-center bg-orange-500 text-white font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-orange-600 shadow-sm transition mb-2 w-full text-center">
                                                Perbaiki Berkas
                                            </a>
                                        @endif

                                        <!-- 3. Form Hibrida (Midtrans + Upload Manual) -->
                                        @if($item->status == 'Disetujui' || $item->status == 'Proses Pemasangan' || $item->status == 'Selesai')
                                            
                                            <!-- Jika Belum Ada Bukti Pembayaran -->
                                            @if(!$item->bukti_pembayaran && $item->status == 'Disetujui')
                                                <div class="mt-4 p-4 bg-blue-50 rounded-2xl border border-blue-200 shadow-inner">
                                                    <div class="text-center mb-4">
                                                        <p class="text-sm text-blue-900 font-black mb-1">🎉 Berkas Disetujui!</p>
                                                        <p class="text-[11px] text-blue-700 font-medium">Langkah 1: Bayar via QRIS. Langkah 2: Unggah Screenshot.</p>
                                                    </div>
                                                    
                                                    <!-- FORM: Mengirim Tipe Bangunan dan File Foto ke Controller -->
                                                    <form action="{{ route('pengajuan.bayar', $item->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
                                                        @csrf
                                                        
                                                        <!-- Pilihan Tipe Bangunan -->
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Pilih Tipe Pemasangan</label>
                                                            <select id="tipe_bangunan_{{ $item->id }}" name="tipe_bangunan" required class="w-full bg-white border border-blue-300 rounded-lg p-2 text-xs focus:ring-blue-500 text-gray-700">
                                                                <option value="" disabled selected>-- Pilih Tipe & Harga --</option>
                                                                <option value="Rumah">Rumah Tinggal - Rp 1.500.000</option>
                                                                <option value="Ruko">Ruko / Usaha - Rp 2.500.000</option>
                                                            </select>
                                                        </div>

                                                        <!-- Tombol Tampilkan QRIS Midtrans -->
                                                        <button type="button" onclick="bayarMidtrans({{ $item->id }})" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2.5 px-3 rounded-lg shadow-sm w-full transition flex justify-center items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                                            Tampilkan QRIS Midtrans
                                                        </button>

                                                        <div class="border-t border-blue-200 my-1"></div>

                                                        <!-- Upload Bukti Manual -->
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Unggah Screenshot Bukti Bayar</label>
                                                            <input type="file" name="bukti_pembayaran" required class="text-[10px] w-full bg-white border border-blue-300 rounded-lg p-1.5 focus:ring-blue-500">
                                                        </div>

                                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-3 rounded-lg shadow-md w-full transition">Kirim Bukti Pembayaran</button>
                                                    </form>
                                                </div>
                                            
                                            <!-- Jika Bukti Pembayaran Sudah Ada -->
                                            @elseif($item->bukti_pembayaran)
                                                <div class="mt-3 p-3 bg-green-50 rounded-xl border border-green-200 flex flex-col items-center text-center">
                                                    <span class="inline-block text-[10px] font-black text-green-700 mb-0.5 uppercase tracking-widest flex items-center gap-1">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                                        Menunggu Verifikasi Admin
                                                    </span>
                                                    <span class="text-[10px] text-green-600 font-bold">({{ $item->tipe_bangunan ?? 'Tipe Belum Dipilih' }})</span>
                                                    <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}" target="_blank" class="text-[11px] text-blue-600 hover:text-blue-800 hover:underline font-bold mt-1 bg-white px-2 py-1 rounded border border-blue-100">
                                                        Lihat Bukti Anda
                                                    </a>
                                                </div>
                                            @endif
                                        @endif

                                        <!-- 4. Tombol Lihat Bukti Selesai dari Admin -->
                                        @if($item->foto_pemasangan)
                                            <a href="{{ asset('storage/' . $item->foto_pemasangan) }}" target="_blank" class="inline-flex justify-center items-center gap-1 bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-bold border border-blue-200 transition mt-2 w-full text-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                Lihat Bukti Pemasangan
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

    <!-- MODAL SURAT PERJANJIAN -->
    <div id="modalPerjanjian" class="hidden fixed inset-0 z-50 bg-black/60 overflow-y-auto flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl relative my-8">
            <div class="p-8 pb-4">
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h2 class="text-2xl font-extrabold uppercase tracking-wide">Surat Perjanjian Pemasangan Sambungan Air Baru</h2>
                    <p class="font-bold text-xl text-blue-800 mt-1">PDAM TIRTA MUSI PALEMBANG</p>
                </div>
                <div class="space-y-6 text-gray-800 text-sm md:text-base">
                    <div class="grid grid-cols-3 gap-2">
                        <div class="font-bold">Nomor Pengajuan</div>
                        <div class="col-span-2">: <span class="italic text-gray-500 font-semibold">[Otomatis Dibuat Sistem]</span></div>
                    </div>
                    <div>
                        <h3 class="font-bold border-b border-gray-300 pb-1 mb-2 bg-gray-100 px-2">DATA PEMOHON</h3>
                        <table class="w-full text-left ml-2">
                            <tr><td class="w-1/3 py-1">Nama Lengkap</td><td class="w-2/3 py-1">: <span id="preview_nama" class="font-bold uppercase"></span></td></tr>
                            <tr><td class="py-1">Alamat</td><td class="py-1">: <span id="preview_alamat"></span></td></tr>
                            <tr><td class="py-1">No. WhatsApp</td><td class="py-1">: <span id="preview_wa"></span></td></tr>
                            <tr><td class="py-1">Tanggal Pengajuan</td><td class="py-1">: <span class="font-medium">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span></td></tr>
                        </table>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 bg-gray-100 px-2">PERNYATAAN PEMOHON</h3>
                        <p class="text-justify ml-2">Saya yang bertanda tangan di bawah ini menyatakan bahwa seluruh data dan dokumen yang saya unggah pada sistem pengajuan pemasangan sambungan air baru adalah benar dan dapat dipertanggungjawabkan.</p>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 bg-gray-100 px-2">KETENTUAN PELAYANAN</h3>
                        <ol class="list-decimal pl-7 space-y-1 text-justify pr-2">
                            <li>Pemohon bersedia mematuhi seluruh ketentuan pelayanan yang berlaku di PDAM Tirta Musi Palembang.</li>
                            <li>Pemohon bersedia dilakukan survei lokasi dan verifikasi data sebelum proses pemasangan dilaksanakan.</li>
                            <li>PDAM Tirta Musi berhak menolak pengajuan apabila ditemukan data atau dokumen yang tidak sesuai.</li>
                            <li>Pemohon wajib menjaga meter air dan instalasi yang telah dipasang oleh PDAM Tirta Musi.</li>
                            <li>Pemohon wajib memenuhi kewajiban pembayaran sesuai ketentuan yang berlaku setelah sambungan air aktif.</li>
                            <li>Segala ketentuan yang belum diatur dalam surat ini akan mengikuti peraturan pelayanan PDAM Tirta Musi yang berlaku.</li>
                        </ol>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1 bg-gray-100 px-2">PERSETUJUAN</h3>
                        <p class="text-justify ml-2">Dengan ini saya menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan yang tercantum dalam surat perjanjian ini sebagai syarat pengajuan pemasangan sambungan air baru. Persetujuan diberikan secara elektronik melalui sistem pada saat pengajuan dilakukan.</p>
                        <p class="text-justify italic text-xs text-gray-500 mt-4 ml-2">Dokumen ini dibuat dan disetujui secara elektronik melalui sistem pengajuan pemasangan sambungan air baru PDAM Tirta Musi Palembang sehingga tidak memerlukan tanda tangan basah.</p>
                    </div>
                </div>
            </div>
            <div class="px-8 py-4 bg-gray-50 border-t border-b border-gray-200">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" id="checkSetuju" class="mt-1 w-6 h-6 text-blue-600 rounded border-gray-400 focus:ring-blue-500 transition duration-200 cursor-pointer">
                    <span class="text-gray-800 font-bold select-none pt-0.5">Saya telah membaca dan menyetujui seluruh isi Surat Perjanjian di atas.</span>
                </label>
            </div>
            <div class="p-6 flex justify-end gap-3 rounded-b-xl bg-white">
                <button type="button" id="btnBatal" class="px-6 py-2.5 bg-gray-200 text-gray-800 font-bold rounded-lg hover:bg-gray-300 transition">Batal / Edit Data</button>
                <button type="button" id="btnFinalSubmit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg opacity-50 cursor-not-allowed transition" disabled>Setuju & Kirim Sekarang</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT MODAL & MIDTRANS -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika untuk Form Pengajuan & Surat Perjanjian
            const form = document.getElementById('formPengajuan');
            const btnPreview = document.getElementById('btnPreviewSurat');
            const modal = document.getElementById('modalPerjanjian');
            const btnBatal = document.getElementById('btnBatal');
            const btnFinalSubmit = document.getElementById('btnFinalSubmit');
            const checkSetuju = document.getElementById('checkSetuju');

            const inputNama = document.getElementById('nama_lengkap');
            const inputAlamat = document.getElementById('alamat_lengkap');
            const inputWa = document.getElementById('no_whatsapp');

            if(btnPreview) {
                btnPreview.addEventListener('click', function() {
                    if (!form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }

                    document.getElementById('preview_nama').textContent = inputNama ? inputNama.value : '-';
                    document.getElementById('preview_alamat').textContent = inputAlamat ? inputAlamat.value : '-';
                    document.getElementById('preview_wa').textContent = inputWa ? inputWa.value : '-';

                    modal.classList.remove('hidden');
                });
            }

            if(btnBatal) {
                btnBatal.addEventListener('click', function() {
                    modal.classList.add('hidden');
                    if(checkSetuju) checkSetuju.checked = false;
                    updateSubmitButton(false);
                });
            }

            if(checkSetuju) {
                checkSetuju.addEventListener('change', function() {
                    updateSubmitButton(this.checked);
                });
            }

            function updateSubmitButton(isChecked) {
                if (isChecked) {
                    btnFinalSubmit.disabled = false;
                    btnFinalSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnFinalSubmit.classList.add('hover:bg-blue-700', 'shadow-lg');
                } else {
                    btnFinalSubmit.disabled = true;
                    btnFinalSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                    btnFinalSubmit.classList.remove('hover:bg-blue-700', 'shadow-lg');
                }
            }

            if(btnFinalSubmit) {
                btnFinalSubmit.addEventListener('click', function() {
                    this.textContent = 'Memproses...';
                    this.classList.add('opacity-75', 'cursor-wait');
                    form.submit();
                });
            }
        });

        function bayarMidtrans(id) {
            let tipe = document.getElementById('tipe_bangunan_' + id).value;
            if(!tipe) {
                alert('Silakan pilih tipe pemasangan terlebih dahulu!');
                return;
            }

            // Ganti tombol jadi loading agar tahu proses berjalan
            let btn = event.currentTarget;
            let originalText = btn.innerHTML;
            btn.innerHTML = 'Memproses...';
            btn.disabled = true;

            fetch(`/pengajuan/${id}/get-snap-token`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json', // INI WAJIB ADA AGAR LARAVEL TIDAK KIRIM HTML
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ tipe_bangunan: tipe })
            })
            .then(async response => {
                // Jika server gagal (misal 404, 419, 500)
                if (!response.ok) {
                    let errText = await response.text();
                    console.error("DETAIL ERROR DARI SERVER:", errText);
                    throw new Error("SERVER ERROR " + response.status + ". Silakan cek Console (F12).");
                }
                return response.json();
            })
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                if(data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result){ alert("Pembayaran disimulasikan!"); },
                        onPending: function(result){ alert("Menunggu pembayaran!"); },
                        onError: function(result){ alert("Pembayaran gagal/batal."); }
                    });
                } else {
                    alert("Token Midtrans kosong dari server!");
                }
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                console.error("Error Sistem:", error);
                alert(error.message); // Ini akan menampilkan angka error aslinya!
            });
        }
    </script>
</x-app-layout>