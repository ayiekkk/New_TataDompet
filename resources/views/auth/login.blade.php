<x-guest-layout>
    <div class="min-h-screen flex flex-col md:flex-row bg-[#f0f2f5] p-4 md:p-10">
        <div class="w-full md:w-1/2 bg-white flex flex-col p-8 md:p-16 rounded-t-3xl md:rounded-l-3xl md:rounded-tr-none relative shadow-xl">
            
            <div class="absolute top-8 right-8 text-sm">
                <span class="text-gray-400">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar</a>
            </div>

            <div class="my-auto max-w-md w-full mx-auto">
                <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Selamat Datang</h1>
                <p class="text-gray-400 mb-10">Silakan masuk untuk mengelola keuangan Anda.</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <div class="relative border-2 border-gray-100 rounded-xl focus-within:border-blue-600 p-3 transition">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">E-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full border-none p-0 focus:ring-0 text-slate-800 placeholder-gray-300 font-medium" placeholder="email@contoh.com">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300">@</span>
                    </div>

                    <div class="relative border-2 border-gray-100 rounded-xl focus-within:border-blue-600 p-3 transition">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Password</label>
                        <input type="password" name="password" required
                            class="w-full border-none p-0 focus:ring-0 text-slate-800 placeholder-gray-300 font-medium" placeholder="6+ karakter">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-600 font-bold hover:underline" href="{{ route('password.request') }}">Lupa Sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition duration-300">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-10">
                    
                </div>
            </div>
        </div>

        <div class="hidden md:flex w-1/2 bg-blue-600 rounded-r-3xl p-16 flex-col justify-center text-white relative overflow-hidden shadow-xl">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] border-[50px] border-white rounded-full"></div>
                <div class="absolute bottom-[-20%] left-[-20%] w-[400px] h-[400px] border-[40px] border-white rounded-full"></div>
            </div>

            <div class="relative z-10">
                <div class="bg-blue-400/30 w-12 h-12 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H16.017C14.9124 8 14.017 7.10457 14.017 6V5C14.017 4.44772 14.4647 4 15.017 4H21.017C21.5693 4 22.017 4.44772 22.017 5V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM3.01697 21L3.01697 18C3.01697 16.8954 3.9124 16 5.01697 16H8.01697C8.56925 16 9.01697 15.5523 9.01697 15V9C9.01697 8.44772 8.56925 8 8.01697 8H5.01697C3.9124 8 3.01697 7.10457 3.01697 6V5C3.01697 4.44772 3.46468 4 4.01697 4H10.017C10.5693 4 11.017 4.44772 11.017 5V15C11.017 18.3137 8.33068 21 5.01697 21H3.01697Z"/></svg>
                </div>
                <h2 class="text-6xl font-bold leading-tight mb-8">Wujudkan <br> Impianmu.</h2>
                <div class="border-l-2 border-blue-400 pl-6">
                    <p class="text-blue-100 text-lg mb-6 leading-relaxed italic">
                        "Kelola keuanganmu dengan bijak hari ini, untuk kebebasan finansial di hari esok."
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>