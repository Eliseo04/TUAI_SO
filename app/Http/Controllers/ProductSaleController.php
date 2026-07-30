<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSale;
use App\Models\Outlet;
use Illuminate\Http\Request;

class ProductSaleController extends Controller
{
    // 1. Tampilkan halaman input Penjualan Produk Harian
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $outlet = Outlet::first();
        $products = Product::all();

        $sales = ProductSale::where('outlet_id', $outlet->outlet_id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('product_id');

        return view('auditor.sales.index', compact('products', 'sales', 'outlet', 'tanggal'));
    }

    // 2. Simpan Qty produk terjual
    public function store(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|exists:outlets,outlet_id',
            'tanggal' => 'required|date',
            'qty' => 'required|array',
        ]);

        foreach ($request->qty as $productId => $qtyTerjual) {
            ProductSale::updateOrCreate(
                [
                    'outlet_id' => $request->outlet_id,
                    'product_id' => $productId,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'qty_terjual' => $qtyTerjual ?? 0,
                    'input_by' => auth()->id() ?? 1,
                ]
            );
        }

        return redirect()->back()->with('success', 'Data penjualan produk berhasil disimpan!');
    }
}