<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalSales' => Sale::count(),
            'totalRevenue' => Sale::sum('grand_total'),
            'latestSales' => Sale::latest()->take(5)->get(),
        ]);
    }
}
