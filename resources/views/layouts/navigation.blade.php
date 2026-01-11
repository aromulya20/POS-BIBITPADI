<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-md">
    <div class="w-full px-8">
        <div class="flex justify-between h-20">

            <!-- LEFT -->
            <div class="flex items-center gap-14">

                <!-- Logo -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <x-application-logo class="block h-12 w-auto fill-current text-emerald-600" />
                    <span class="font-extrabold text-2xl text-gray-800 tracking-tight">
                        Admin Panel
                    </span>
                </a>

                <!-- MENU -->
                <div class="hidden sm:flex items-center gap-10">

                    {{-- Dashboard --}}
                    <x-nav-link
                        :href="route('admin.dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="flex items-center gap-3 text-lg font-semibold transition
                        {{ request()->routeIs('dashboard') 
                            ? 'text-emerald-600 border-b-4 border-emerald-600 pb-1' 
                            : 'text-gray-600 hover:text-emerald-600' }}">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                        </svg>
                        Dashboard
                    </x-nav-link>

                    {{-- Produk --}}
                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')"
                        class="flex items-center gap-3 text-lg font-semibold transition
                        {{ request()->routeIs('products.*') 
                            ? 'text-emerald-600 border-b-4 border-emerald-600 pb-1' 
                            : 'text-gray-600 hover:text-emerald-600' }}">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-8 5-8-5m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6" />
                        </svg>
                        Produk
                    </x-nav-link>

                    {{-- Penjualan --}}
                    <x-nav-link
                        :href="route('sales.index')"
                        :active="request()->routeIs('sales.*')"
                        class="flex items-center gap-3 text-lg font-semibold transition
                        {{ request()->routeIs('sales.*') 
                            ? 'text-emerald-600 border-b-4 border-emerald-600 pb-1' 
                            : 'text-gray-600 hover:text-emerald-600' }}">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14l6-6m0 0l-6-6m6 6H3m13 7a2 2 0 002-2V5a2 2 0 00-2-2h-4" />
                        </svg>
                        Penjualan
                    </x-nav-link>

                </div>
            </div>

            <!-- RIGHT (USER) -->
            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-gray-100 transition focus:outline-none">

                            <div
                                class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold uppercase">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>

                            <div class="text-left">
                                <p class="text-base font-bold text-gray-800">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    Administrator
                                </p>
                            </div>

                            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-3">
                            Profil
                        </x-dropdown-link>

                        <div class="border-t my-2"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-600">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                    class="p-3 rounded-lg text-gray-600 hover:bg-gray-100 transition">
                    <svg class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>
