<div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 p-10">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-14">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
                Dashboard Penjualan
            </h1>
            <p class="text-slate-500 mt-2">
                Monitoring & analisis transaksi penjualan secara realtime
            </p>

            <span class="inline-flex items-center gap-2 mt-4
                         bg-emerald-100 text-emerald-700
                         px-4 py-1.5 rounded-full text-sm font-semibold">
                ● Data Langsung
            </span>
        </div>

        <a href="{{ route('sales.create') }}"
           class="inline-flex items-center gap-3
                  bg-indigo-600 hover:bg-indigo-700
                  text-white px-7 py-4 rounded-2xl
                  shadow-lg shadow-indigo-600/20">
            Transaksi Baru
        </a>
    </div>

    {{-- KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-8 mb-16">

        <x-kpi title="Total Pendapatan"
               :value="'Rp '.number_format($this->totalRevenue)"
               color="emerald"/>

        <x-kpi title="Total Transaksi"
               :value="$this->totalSales"
               color="indigo"/>

        <x-kpi title="Pendapatan Hari Ini"
               :value="'Rp '.number_format($this->todayRevenue)"
               color="sky"/>

        <x-kpi title="Jumlah Produk"
               :value="$this->totalProducts"
               color="purple"/>

    </div>

    {{-- GRAFIK PENJUALAN --}}
    <div class="bg-white rounded-3xl shadow-xl p-8 mb-16">

        <div class="flex justify-between mb-6">
            <h3 class="text-xl font-bold">Tren Penjualan</h3>
            <span class="text-sm text-slate-500">30 Hari Terakhir</span>
        </div>

        <div id="chart-data"
             data-labels='@json($chart["labels"])'
             data-values='@json($chart["values"])'></div>

        <canvas id="salesChart" height="110"></canvas>
    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="bg-white rounded-3xl p-8 shadow mb-16">
        <h3 class="text-xl font-bold mb-6">Produk Terlaris</h3>

        <div class="space-y-5">
            @foreach($produkTerlaris as $i => $produk)
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full bg-indigo-100
                                     flex items-center justify-center font-bold">
                            {{ $i + 1 }}
                        </span>
                        <div>
                            <p class="font-semibold">{{ $produk->nama }}</p>
                            <p class="text-sm text-slate-500">
                                {{ $produk->jumlah }} unit terjual
                            </p>
                        </div>
                    </div>

                    <p class="font-bold text-emerald-600">
                        Rp {{ number_format($produk->total) }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="bg-white rounded-3xl shadow mb-16">
        <div class="p-6 border-b">
            <h3 class="text-xl font-bold">Transaksi Terbaru</h3>
        </div>

        <div class="divide-y">
            @foreach($transaksiTerbaru as $transaksi)
                <div class="p-6 flex justify-between hover:bg-slate-50">
                    <div>
                        <p class="font-semibold">{{ $transaksi->invoice_number }}</p>
                        <p class="text-sm text-slate-500">
                            {{ $transaksi->sale_date->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-6">
                        <p class="font-bold text-emerald-600">
                            Rp {{ number_format($transaksi->grand_total) }}
                        </p>

                        <a href="{{ route('sales.show', $transaksi->id) }}"
                           class="text-indigo-600">
                            Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const el = document.getElementById('chart-data');
    if (!el) return;

    const labels = JSON.parse(el.dataset.labels);
    const values = JSON.parse(el.dataset.values);

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data: values,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,0.15)',
                borderWidth: 3,
                tension: 0.45,
                fill: true,
                pointRadius: 0
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: {
                        callback: v => 'Rp ' + v.toLocaleString()
                    }
                }
            }
        }
    });
});
</script>
