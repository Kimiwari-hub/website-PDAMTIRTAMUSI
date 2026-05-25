<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 text-gray-900">
    <title>Masuk - PDAM Tirta Musi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased font-sans">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-10">
            <div class="flex flex-col items-center mb-10">
                <a href="/">
                    <img src="{{ asset('logo_pdam.png') }}" alt="Logo PDAM" class="h-28 w-auto mb-6">
                </a>
                <h2 class="text-2xl font-extrabold text-gray-900">Portal Pelanggan</h2>
                <p class="text-gray-500 text-sm mt-1">Silakan masuk ke akun Anda</p>
            </div>

            {{ $slot }}
        </div>
        
        <p class="mt-10 text-gray-400 text-xs">© 2026 PDAM Tirta Musi Palembang. Versi 2.0</p>
    </div>
</body>
</html>