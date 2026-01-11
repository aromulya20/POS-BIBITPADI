@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-100 flex justify-center p-8">

<div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8">

    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Sales Receipt</h2>
        <p class="text-slate-500">{{ $sale->invoice_number }}</p>
        <p class="text-sm text-slate-400 mt-1">
            {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y H:i') }}
        </p>
    </div>

    <div class="border-t border-b py-4 mb-4">
        @foreach($sale->items as $item)
        <div class="flex justify-between text-sm mb-2">
            <div>
                <p class="font-medium">{{ $item->product->name }}</p>
                <p class="text-slate-400">
                    {{ $item->quantity }} × Rp {{ number_format($item->price) }}
                </p>
            </div>
            <p class="font-semibold">
                Rp {{ number_format($item->subtotal) }}
            </p>
        </div>
        @endforeach
    </div>

    <div class="flex justify-between items-center mb-6">
        <p class="text-lg font-semibold">Total</p>
        <p class="text-2xl font-bold text-emerald-600">
            Rp {{ number_format($sale->grand_total) }}
        </p>
    </div>

    <div class="flex gap-4">
        <button onclick="window.print()"
                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl">
            <i class="fa-solid fa-print"></i>
            Print
        </button>

        <a href="{{ route('sales.index') }}"
           class="flex-1 text-center bg-slate-200 hover:bg-slate-300
                  text-slate-800 py-3 rounded-xl">
            Back
        </a>
    </div>

</div>
</div>
@endsection
