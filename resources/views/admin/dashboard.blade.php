@extends('layouts.app')

@section('title', 'Business Intelligence Dashboard')

@section('content')

<div class="space-y-20">

{{-- ================= EXECUTIVE HEADER ================= --}}
<section>
    <h1 class="text-4xl font-bold text-slate-900 tracking-tight">
        Dashboard Admin
    </h1>
    <p class="text-slate-500 mt-3 max-w-2xl leading-relaxed">
        Analisis performa bisnis penjualan bibit padi berbasis data
        transaksi dan aktivitas operasional terkini.
    </p>
</section>


{{-- ================= KPI METRICS ================= --}}
<section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

@php
$cards = [
    ['label'=>'Total Revenue','value'=>'Rp '.number_format($totalRevenue),'color'=>'emerald','desc'=>'Pendapatan kumulatif'],
    ['label'=>'Total Transactions','value'=>$totalSales,'color'=>'indigo','desc'=>'Transaksi tercatat'],
    ['label'=>'Active Products','value'=>$totalProducts,'color'=>'sky','desc'=>'Produk aktif'],
    ['label'=>'Avg Transaction','value'=>'Rp '.($totalSales ? number_format($totalRevenue/$totalSales) : 0),'color'=>'violet','desc'=>'Nilai rata-rata']
];
@endphp

@foreach($cards as $card)
<div class="group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm
            hover:shadow-lg hover:-translate-y-1 transition-all duration-300">

    <p class="text-sm text-slate-500">{{ $card['label'] }}</p>

    <p class="text-3xl font-bold text-slate-900 mt-2">
        {{ $card['value'] }}
    </p>

    <div class="mt-5 flex items-center gap-2 text-sm text-{{ $card['color'] }}-600">
        <span class="w-2 h-2 rounded-full bg-{{ $card['color'] }}-500"></span>
        {{ $card['desc'] }}
    </div>
</div>
@endforeach

</section>


{{-- ================= INSIGHT & ACTION ================= --}}
<section class="grid grid-cols-1 lg:grid-cols-3 gap-8">

{{-- INSIGHT --}}
<div class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm lg:col-span-2">
    <h3 class="text-xl font-semibold text-slate-900 mb-4">
        Business Health Overview
    </h3>

    <ul class="space-y-3 text-slate-600 leading-relaxed text-sm list-disc list-inside">
        <li>Pertumbuhan revenue konsisten dari produk aktif.</li>
        <li>Nilai transaksi rata-rata berada pada level optimal.</li>
        <li>Tidak ditemukan penurunan signifikan aktivitas penjualan.</li>
    </ul>
</div>

{{-- CTA --}}
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 to-emerald-700
            p-8 text-white shadow-xl">

    <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>

    <h3 class="text-xl font-semibold mb-2">
        Transaksi Penjualan
    </h3>

    <p class="text-emerald-100 text-sm mb-6 leading-relaxed">
        Input transaksi baru secara cepat dan akurat
    </p>

    <a href="{{ route('sales.create') }}"
       class="inline-flex items-center justify-center gap-3
              w-full bg-white text-emerald-700
              px-6 py-4 rounded-xl font-semibold
              hover:bg-emerald-50 transition
              active:scale-95 shadow">

        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4"/>
        </svg>

        Transaksi Baru
    </a>
</div>

</section>


{{-- ================= RECENT ACTIVITY ================= --}}
<section class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100">

    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-semibold text-slate-900">
            Aktivitas Operasional Terbaru
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b text-slate-500">
                    <th class="py-4 text-left font-medium">Invoice</th>
                    <th class="text-left font-medium">Tanggal</th>
                    <th class="text-left font-medium">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestSales as $sale)
                <tr class="border-b hover:bg-slate-50 transition">
                    <td class="py-4 font-medium text-slate-700">
                        {{ $sale->invoice_number }}
                    </td>
                    <td class="text-slate-600">
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                    </td>
                    <td class="font-semibold text-emerald-600">
                        Rp {{ number_format($sale->grand_total) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-10 text-center text-slate-500">
                        Belum ada aktivitas transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

</div>
@endsection
