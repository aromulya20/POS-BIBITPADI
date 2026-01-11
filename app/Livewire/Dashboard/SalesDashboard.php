<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SalesDashboard extends Component
{
    /* ================= KPI ================= */

    public function getTotalRevenueProperty()
    {
        return Sale::sum('grand_total');
    }

    public function getTotalSalesProperty()
    {
        return Sale::count();
    }

    public function getTodayRevenueProperty()
    {
        return Sale::whereDate('sale_date', today())->sum('grand_total');
    }

    public function getTotalProductsProperty()
    {
        return Product::count();
    }

    /* ================= RENDER ================= */

    public function render()
    {
        /* TREN PENJUALAN 30 HARI */
        $chart = Sale::select(
                DB::raw('DATE(sale_date) as tanggal'),
                DB::raw('SUM(grand_total) as total')
            )
            ->whereDate('sale_date', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        /* PRODUK TERLARIS */
        $produkTerlaris = DB::table('sale_items')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->select(
                'products.name as nama',
                DB::raw('SUM(sale_items.quantity) as jumlah'),
                DB::raw('SUM(sale_items.subtotal) as total')
            )
            ->groupBy('products.name')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get();

        return view('livewire.dashboard.sales-dashboard', [
            'transaksiTerbaru' => Sale::latest()->limit(8)->get(),
            'produkTerlaris' => $produkTerlaris,
            'chart' => [
                'labels' => $chart->pluck('tanggal'),
                'values' => $chart->pluck('total'),
            ],
        ]);
    }
}
