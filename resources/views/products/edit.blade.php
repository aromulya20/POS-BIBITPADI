@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-emerald-700 tracking-tight">
            Edit Produk Bibit
        </h1>
        <p class="text-slate-600 mt-2">
            Perbarui informasi produk bibit padi
        </p>
    </div>

    {{-- FORM CARD --}}
    <div class="bg-white/90 backdrop-blur-xl
                border border-white/40
                rounded-3xl shadow-2xl p-8">

        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              class="space-y-8">
            @csrf
            @method('PUT')

            {{-- NAMA PRODUK --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Produk
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3
                              focus:ring-2 focus:ring-emerald-500
                              focus:border-emerald-500 transition">
            </div>

            {{-- JENIS BIBIT --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">
                    Jenis Bibit
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- FS --}}
                    <label class="cursor-pointer">
                        <input type="radio"
                               name="type"
                               value="FS"
                               class="peer hidden"
                               {{ $product->type === 'FS' ? 'checked' : '' }}
                               required>

                        <div class="p-4 rounded-2xl border
                                    border-slate-200
                                    peer-checked:border-emerald-600
                                    peer-checked:bg-emerald-50
                                    transition">

                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100
                                            flex items-center justify-center
                                            text-emerald-600 font-bold">
                                    FS
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Bibit Tanam Ulang
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        Untuk siklus lanjutan
                                    </p>
                                </div>
                            </div>

                        </div>
                    </label>

                    {{-- SS --}}
                    <label class="cursor-pointer">
                        <input type="radio"
                               name="type"
                               value="SS"
                               class="peer hidden"
                               {{ $product->type === 'SS' ? 'checked' : '' }}>

                        <div class="p-4 rounded-2xl border
                                    border-slate-200
                                    peer-checked:border-indigo-600
                                    peer-checked:bg-indigo-50
                                    transition">

                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-indigo-100
                                            flex items-center justify-center
                                            text-indigo-600 font-bold">
                                    SS
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Bibit Tanam Baru
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        Untuk lahan baru
                                    </p>
                                </div>
                            </div>

                        </div>
                    </label>

                </div>
            </div>

            {{-- HARGA & STOK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Harga
                    </label>
                    <input type="number"
                           name="price"
                           value="{{ old('price', $product->price) }}"
                           required
                           class="w-full rounded-xl border border-slate-200
                                  px-4 py-3
                                  focus:ring-2 focus:ring-emerald-500
                                  focus:border-emerald-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Stok
                    </label>
                    <input type="number"
                           name="stock"
                           value="{{ old('stock', $product->stock) }}"
                           required
                           class="w-full rounded-xl border border-slate-200
                                  px-4 py-3
                                  focus:ring-2 focus:ring-emerald-500
                                  focus:border-emerald-500 transition">
                </div>

            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-4 pt-6">

                <a href="{{ route('products.index') }}"
                   class="px-6 py-3 rounded-xl
                          bg-slate-100 hover:bg-slate-200
                          text-slate-700 font-medium transition">
                    Batal
                </a>

                <button
                    class="px-8 py-3 rounded-xl
                           bg-gradient-to-r from-emerald-600 to-emerald-700
                           text-white font-semibold
                           shadow-lg hover:shadow-emerald-300/40
                           transition active:scale-95">
                    Update Produk
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
