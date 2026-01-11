<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * HALAMAN POS
     */
    public function create()
    {
        return view('sales.create', [
            'products' => Product::where('stock', '>', 0)->get()
        ]);
    }

    /**
     * SIMPAN TRANSAKSI
     */
    public function store(Request $request)
    {
        $sale = DB::transaction(function () use ($request) {

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis'),
                'sale_date'      => now(),
                'grand_total'    => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                $subtotal = $product->price * $item['quantity'];

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'price'      => $product->price,
                    'quantity'   => $item['quantity'],
                    'subtotal'   => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
                $total += $subtotal;
            }

            $sale->update(['grand_total' => $total]);

            return $sale;
        });

        // ⬅️ LANGSUNG KE STRUK
        return redirect()->route('sales.show', $sale);
    }

    /**
     * DETAIL + CETAK STRUK
     */
    public function show(Sale $sale)
    {
        $sale->load('items.product');
        return view('sales.show', compact('sale'));
    }
}
