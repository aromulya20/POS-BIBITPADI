<x-guest-layout>
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <div class="relative hidden lg:flex items-center justify-center overflow-hidden
                    bg-gradient-to-br from-green-700 via-green-600 to-emerald-600">

            <!-- Background Image -->
            <img src="{{ asset('images/padi.jpeg') }}"
                 alt="Bibit Padi"
                 class="absolute inset-0 w-full h-full object-cover
                        opacity-40 mix-blend-overlay scale-105">

            <div class="absolute inset-0
                        bg-gradient-to-t from-green-900/80 via-green-700/60 to-green-500/40">
            </div>

            <div class="absolute inset-0 backdrop-blur-[2px]"></div>

            <!-- Content -->
            <div class="relative z-10 px-16 text-white max-w-xl">
                <div class="flex items-center gap-4 mb-8">
                    <!-- Icon Padi -->
                    <svg class="w-12 h-12" fill="none" stroke="currentColor"
                        stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v18m0 0c-4.418 0-8-3.582-8-8
                               0-2.21.896-4.21 2.343-5.657
                               M12 21c4.418 0 8-3.582 8-8
                               0-2.21-.896-4.21-2.343-5.657" />
                    </svg>

                    <h1 class="text-3xl font-bold tracking-wide">
                        SIM Bibit Padi
                    </h1>
                </div>

                <h2 class="text-4xl font-bold leading-tight mb-4">
                    Digitalisasi Penjualan <br> Bibit Padi
                </h2>

                <p class="text-lg text-white/90">
                    Sistem manajemen modern untuk mendukung
                    pertanian berkelanjutan dan efisien.
                </p>
            </div>
        </div>

        <!-- ================= RIGHT : LOGIN FORM ================= -->
        <div class="flex items-center justify-center px-6 py-12 bg-gray-50">
            <div
                class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8
                       transition-all duration-300 hover:shadow-2xl">

                <!-- Logo Mobile -->
                <div class="flex justify-center mb-6 lg:hidden">
                    <svg class="w-12 h-12 text-green-600" fill="none"
                        stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v18m0 0c-4.418 0-8-3.582-8-8
                               M12 21c4.418 0 8-3.582 8-8" />
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800">
                    Login Akun
                </h2>
                <p class="text-center text-gray-500 mt-1 mb-8">
                    Masuk ke sistem penjualan bibit padi
                </p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5A2.25 2.25 0 0119.5 19.5h-15
                                           A2.25 2.25 0 012.25 17.25V6.75
                                           m19.5 0L12 13.5 2.25 6.75" />
                                </svg>
                            </span>
                            <input type="email" name="email" required
                                class="w-full pl-10 pr-4 py-2.5 rounded-lg border
                                       focus:ring-2 focus:ring-green-500
                                       focus:border-green-500 transition"
                                placeholder="email@contoh.com">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V7.875a4.5 4.5 0 10-9 0V10.5
                                           m-.75 0h10.5
                                           A1.5 1.5 0 0118.75 12v6.75
                                           A1.5 1.5 0 0117.25 20.25H6.75
                                           A1.5 1.5 0 015.25 18.75V12
                                           A1.5 1.5 0 016.75 10.5z" />
                                </svg>
                            </span>
                            <input type="password" name="password" required
                                class="w-full pl-10 pr-4 py-2.5 rounded-lg border
                                       focus:ring-2 focus:ring-green-500
                                       focus:border-green-500 transition"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-gray-600">
                            <input type="checkbox"
                                class="rounded border-gray-300
                                       text-green-600 focus:ring-green-500">
                            Ingat saya
                        </label>
                        <a href="{{ route('password.request') }}"
                           class="text-green-600 hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full py-3 rounded-lg font-semibold text-white
                               bg-gradient-to-r from-green-600 to-emerald-600
                               transition-all duration-300
                               hover:-translate-y-0.5 hover:shadow-lg">
                        Masuk
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-guest-layout>
