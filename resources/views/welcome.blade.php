<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Asset PDAM Tirta Musi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #020617; }
        h1, h2, h3 { font-family: 'Space Grotesk', sans-serif; }
        .bg-pattern {
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .neo-card {
            background: linear-gradient(145deg, #0f172a, #020617);
            border: 1px solid #1e293b;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
        }
        .neo-card:hover {
            border-color: #38bdf8;
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
        .glow-text {
            text-shadow: 0 0 20px rgba(56, 189, 248, 0.5);
        }
    </style>
</head>
<body class="antialiased text-slate-300 bg-pattern">

    <nav class="fixed top-0 w-full z-50 bg-slate-950/80 backdrop-blur-xl border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-sky-500 rounded-lg flex items-center justify-center shadow-[0_0_15px_rgba(14,165,233,0.5)]">
                    <img src="{{ asset('logo_pdam.png') }}" class="h-7 w-auto" alt="Logo">
                </div>
                <span class="text-xl font-bold tracking-tighter text-white">TIRTA<span class="text-sky-500">ASSET</span></span>
            </div>
            
            <div class="flex items-center gap-8">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-sky-400 hover:text-white transition">Masuk Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-sky-400 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-sky-600 hover:bg-sky-500 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-sky-900/20 transition">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="pt-40 pb-20 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-sky-500/10 border border-sky-500/20">
                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-sky-500">Asset Management System v2.6</span>
                </div>
                
                <h1 class="text-6xl lg:text-8xl font-bold text-white leading-[0.9] glow-text">
                    Lapor & Perbaiki <br> <span class="text-slate-500 italic font-light">Tanpa Hambatan.</span>
                </h1>
                
                <p class="text-xl text-slate-400 max-w-xl leading-relaxed">
                    Ubah cara kerja manual menjadi digital. Platform cerdas untuk <span class="text-white">pelaporan kerusakan</span> dan manajemen barang kantor PDAM Tirta Musi yang lebih responsif.
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="{{ route('register') }}" class="group relative px-10 py-4 bg-white text-slate-950 font-black rounded-xl overflow-hidden transition-all">
                        <span class="relative z-10">Mulai Pelaporan</span>
                        <div class="absolute inset-0 bg-sky-400 translate-y-[100%] group-hover:translate-y-0 transition-transform duration-300"></div>
                    </a>
                    <div class="flex items-center gap-4 px-6 text-slate-500 border-l border-slate-800 ml-4 font-medium">
                        <span class="text-white">500+</span> Aset Terpantau
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="absolute -inset-4 bg-sky-500/10 blur-3xl rounded-full"></div>
                <div class="neo-card relative p-8 rounded-3xl space-y-6 overflow-hidden">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-slate-900 rounded-2xl border border-slate-800">
                            <svg class="w-6 h-6 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-xs font-mono text-slate-500">STATUS: ACTIVE</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-2xl font-bold text-white">Statistik Sistem</h3>
                        <p class="text-sm text-slate-500 italic">Data pelaporan 24 jam terakhir</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-950/50 rounded-2xl border border-slate-900">
                            <span class="block text-2xl font-bold text-sky-400">12</span>
                            <span class="text-[10px] uppercase font-bold text-slate-600">Laporan Masuk</span>
                        </div>
                        <div class="p-4 bg-slate-950/50 rounded-2xl border border-slate-900">
                            <span class="block text-2xl font-bold text-emerald-400">98%</span>
                            <span class="text-[10px] uppercase font-bold text-slate-600">Selesai Diperbaiki</span>
                        </div>
                    </div>
                    <div class="pt-4 flex items-center gap-2 text-xs text-slate-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sistem berjalan optimal
                    </div>
                </div>
            </div>
        </div>
    </main>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="neo-card p-8 rounded-3xl">
                <h4 class="text-white font-bold mb-3 uppercase tracking-tighter">01. Identifikasi</h4>
                <p class="text-sm text-slate-500 leading-relaxed">Scan kode barang atau input manual jenis kerusakan aset yang ditemukan.</p>
            </div>
            <div class="neo-card p-8 rounded-3xl">
                <h4 class="text-white font-bold mb-3 uppercase tracking-tighter">02. Penugasan</h4>
                <p class="text-sm text-slate-500 leading-relaxed">Admin akan meneruskan laporan ke teknisi terkait secara otomatis via sistem.</p>
            </div>
            <div class="neo-card p-8 rounded-3xl">
                <h4 class="text-white font-bold mb-3 uppercase tracking-tighter">03. Perbaikan</h4>
                <p class="text-sm text-slate-500 leading-relaxed">Update progress perbaikan langsung melalui foto bukti di lapangan.</p>
            </div>
            <div class="neo-card p-8 rounded-3xl bg-sky-600 border-none">
                <h4 class="text-white font-bold mb-3 uppercase tracking-tighter">04. Selesai</h4>
                <p class="text-sm text-sky-100 leading-relaxed">Barang kembali berfungsi normal dan laporan ditutup secara permanen.</p>
            </div>
        </div>
    </section>

    <footer class="max-w-7xl mx-auto px-6 py-12 border-t border-slate-900 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-3 opacity-50">
            <img src="{{ asset('logo_pdam.png') }}" class="h-6 w-auto grayscale" alt="">
            <span class="text-xs font-bold tracking-widest uppercase">PDAM Tirta Musi &copy; 2026</span>
        </div>
        <div class="flex gap-8 text-xs font-medium text-slate-600 uppercase tracking-widest">
            <a href="#" class="hover:text-sky-500 transition">Kebijakan Privasi</a>
            <a href="#" class="hover:text-sky-500 transition">Syarat Ketentuan</a>
            <a href="#" class="hover:text-sky-500 transition">Pusat Bantuan</a>
        </div>
    </footer>

</body>
</html>