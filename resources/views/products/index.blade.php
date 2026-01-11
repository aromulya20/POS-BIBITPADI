@extends('layouts.app')

@section('content')

<div class="space-y-12">

    {{-- TOP BAR --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-emerald-700">
                Produk Bibit Padi
            </h1>
            <p class="text-slate-600 mt-2 max-w-xl">
                Manajemen produk bibit padi untuk tanam ulang (FS) dan tanam baru (SS)
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="group inline-flex items-center gap-3
                  bg-gradient-to-r from-emerald-600 to-emerald-700
                  text-white px-7 py-3 rounded-2xl shadow-xl
                  hover:shadow-emerald-300/40 transition
                  active:scale-95">

            <span class="bg-white/20 p-2 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 4v16m8-8H4"/>
                </svg>
            </span>

            <span class="font-semibold">
                Produk Baru
            </span>
        </a>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200
                    text-emerald-700 px-6 py-4 rounded-2xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- PRODUCT GRID --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-8">

        @forelse($products as $product)

        <div class="group relative bg-white/80 backdrop-blur-xl
                    border border-white/40 rounded-3xl
                    shadow-lg hover:shadow-2xl
                    transition duration-300">

            {{-- CARD GLOW --}}
            <div class="absolute inset-0 rounded-3xl
                        bg-gradient-to-br from-emerald-200/40 to-transparent
                        opacity-0 group-hover:opacity-100 transition">
            </div>

            {{-- CARD CONTENT --}}
            <div class="relative p-6 space-y-6">

                {{-- TYPE BADGE --}}
                <div class="flex justify-between items-center">
                    <span class="px-4 py-1 rounded-full text-xs font-semibold
                        {{ $product->type === 'SS'
                            ? 'bg-indigo-100 text-indigo-700'
                            : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $product->type === 'SS'
                            ? 'Tanam Baru (SS)'
                            : 'Tanam Ulang (FS)' }}
                    </span>

                    <span class="text-xs text-slate-400">
                        #{{ $product->id }}
                    </span>
                </div>

                {{-- TITLE --}}
                <h2 class="text-lg font-bold text-slate-900 leading-snug">
                    {{ $product->name }}
                </h2>

                {{-- STATS --}}
                <div class="grid grid-cols-2 gap-4 text-sm">

                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-slate-500 text-xs">Harga</p>
                        <p class="font-bold text-slate-900">
                            Rp {{ number_format($product->price) }}
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-slate-500 text-xs">Stok</p>
                        <p class="font-bold text-slate-900">
                            {{ $product->stock }}
                        </p>
                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="flex gap-3 pt-2">

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2
                              bg-slate-100 hover:bg-slate-200
                              text-slate-700 py-2.5 rounded-xl
                              text-sm font-medium transition">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 013.536 3.536L12.536 14.536H9V11z"/>
                        </svg>

                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                            class="w-full inline-flex items-center justify-center gap-2
                                   bg-red-500 hover:bg-red-600
                                   text-white py-2.5 rounded-xl
                                   text-sm font-medium transition">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                            </svg>

                            Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>

        @empty

        <div class="col-span-full text-center py-28">
            <p class="text-slate-500 text-lg">
                Data produk belum tersedia
            </p>
        </div>

        @endforelse

    </div>
</div>

@endsection
