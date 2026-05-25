<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-blue-600 focus:border-blue-600">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-xs font-medium" />
        </div>

        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi</label>
            <input id="password" type="password" name="password" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-blue-600 focus:border-blue-600">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-xs font-medium" />
        </div>

        <div class="flex items-center justify-between mt-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm font-medium text-gray-600">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-blue-600 font-bold hover:underline" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-blue-200">
                Masuk ke Akun
            </button>
        </div>
        
        <div class="text-center text-sm text-gray-500 pt-6 border-t border-gray-100 mt-6">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-black hover:underline ml-1">Daftar di sini</a>
        </div>
    </form>
</x-guest-layout>