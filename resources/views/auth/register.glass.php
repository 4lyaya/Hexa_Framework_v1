<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-tight">Buat Akun <span class="text-indigo-500">Hexa</span></h1>
            <p class="text-gray-500 mt-2 text-sm">Sudah punya akun? <a href="/login" class="text-indigo-500 hover:underline">Masuk di sini</a></p>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-8">

            <form method="POST" action="/register">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Akmal Raditya"
                        required
                    >
                    @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $errors['name'][0] }}</p>
                    @enderror
                </div>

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

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $errors['password'][0] }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">
                    Daftar Sekarang
                </button>
            </form>
        </div>

    </div>
</div>
