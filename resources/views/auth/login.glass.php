<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-tight">Masuk ke <span class="text-indigo-500">Hexa</span></h1>
            <p class="text-gray-500 mt-2 text-sm">Belum punya akun? <a href="/register" class="text-indigo-500 hover:underline">Daftar sekarang</a></p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-8">

            @if(isset($error))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
                {{ $error }}
            </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="kamu@email.com"
                        required
                    >
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $errors['email'][0] }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="••••••••"
                        required
                    >
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $errors['password'][0] }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">
                    Masuk
                </button>
            </form>
        </div>

    </div>
</div>
