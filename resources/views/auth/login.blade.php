<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - PDAM Tirta Musi Palembang</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">

    <div class="min-h-screen bg-cover bg-center relative flex items-center justify-center" 
         style="background-image: url('{{ asset('images/bg-kantor.jpeg') }}');">
        
        <div class="absolute inset-0 bg-black/60 z-0"></div>

        <div class="z-10 w-full max-w-6xl flex flex-col md:flex-row items-center justify-between px-6 py-12 gap-12">
            
            <div class="w-full md:w-1/2 text-white">
                <div class="mb-8 flex items-center gap-4">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo PDAM" class="w-12 object-contain" onerror="this.style.display='none'">
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold tracking-wider">PORTAL</h1>
                        <p class="text-xl font-light">PDAM TIRTA MUSI PALEMBANG</p>
                    </div>
                </div>

                <h2 class="text-2xl mb-8 border-b-2 border-blue-500 inline-block pb-2">Login Pelanggan</h2>

                <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />
                
                <form method="POST" action="{{ route('login') }}" class="w-full max-w-sm">
                    @csrf

                    <div class="mb-6 relative">
                        <label for="email" class="block text-sm font-medium mb-1">Email / No. Sambungan</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full bg-transparent border-0 border-b-2 border-gray-300 px-0 py-2 text-white focus:ring-0 focus:border-white transition-colors">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div class="mb-8 relative">
                        <label for="password" class="block text-sm font-medium mb-1">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                               class="w-full bg-transparent border-0 border-b-2 border-gray-300 px-0 py-2 text-white focus:ring-0 focus:border-white transition-colors">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-white text-blue-800 font-bold py-2 px-8 rounded shadow hover:bg-gray-200 transition">
                            Masuk
                        </button>
                        
                        @if (Route::has('password.request'))
                            <a class="text-sm hover:text-blue-300 hover:underline transition" href="{{ route('password.request') }}">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="w-full md:w-1/2">
                <div class="bg-white/95 backdrop-blur-sm p-8 rounded-lg shadow-2xl text-gray-800">
                    <h3 class="text-2xl font-bold mb-4 text-blue-900 border-b pb-2">Informasi Layanan Pelanggan</h3>
                    <ol class="list-decimal pl-5 space-y-3 text-sm md:text-base leading-relaxed">
                        <li>Jika Anda belum memiliki akun, silakan melakukan <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Registrasi Pelanggan Baru</a> terlebih dahulu.</li>
                        <li>Pastikan Anda memasukkan alamat email yang valid dan terdaftar di sistem kami.</li>
                        <li>Jika Anda lupa kata sandi, gunakan fasilitas <strong>Lupa Kata Sandi</strong> di menu sebelah kiri. Sistem akan mengirimkan tautan pemulihan ke email Anda.</li>
                        <li>Untuk layanan pengaduan atau gangguan teknis air bersih, silakan hubungi Call Center kami di <strong>(0711) 355222</strong>.</li>
                        <li>Seluruh transaksi resmi hanya dilakukan melalui portal ini dan tidak dipungut biaya tambahan di luar tagihan resmi.</li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</body>
</html>