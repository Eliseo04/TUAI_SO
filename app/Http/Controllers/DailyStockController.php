<?php

namespace App\Http\Controllers;

use App\Models\DailyStock;
use App\Models\Ingredient;
use App\Models\Outlet;
use Illuminate\Http\Request;

class DailyStockController extends Controller
{
    // 1. Tampilkan halaman input Stok Harian untuk Mas Tole
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        
        // Contoh: Ambil outlet pertama (atau disesuaikan dengan login user)
        $outlet = Outlet::first(); 
        
        // Ambil semua bahan baku
        $ingredients = Ingredient::all();

        // Ambil data stok harian pada tanggal & outlet terpilih
        $dailyStocks = DailyStock::where('outlet_id', $outlet->outlet_id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('ingredient_id');

        return view('auditor.daily_stock.index', compact(
            'ingredients', 
            'dailyStocks', 
            'outlet', 
            'tanggal'
        ));
    }

    // 2. Simpan atau Update data stok harian yang diisi Mas Tole
    public function store(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|exists:outlets,outlet_id',
            'tanggal' => 'required|date',
            'stok' => 'required|array', // Array input dari form
        ]);

        foreach ($request->stok as $ingredientId => $data) {
            $stokAwal = $data['stok_awal'] ?? null;
            $stokMasuk = $data['stok_masuk'] ?? null;

            // Logika otomatis: Stok Awal + Barang Masuk
            $stokAwalMasuk = null;
            if ($stokAwal !== null && $stokMasuk !== null) {
                $stokAwalMasuk = $stokAwal + $stokMasuk;
            } elseif ($stokAwal !== null) {
                $stokAwalMasuk = $stokAwal;
            } elseif ($stokMasuk !== null) {
                $stokAwalMasuk = $stokMasuk;
            }

            DailyStock::updateOrCreate(
                [
                    'outlet_id' => $request->outlet_id,
                    'ingredient_id' => $ingredientId,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'stok_awal' => $stokAwal,
                    'stok_masuk' => $stokMasuk,
                    'barang_masuk_dari' => $data['barang_masuk_dari'] ?? null,
                    'stok_awal_masuk' => $stokAwalMasuk,
                    'stok_akhir' => $data['stok_akhir'] ?? null,
                    'input_by' => auth()->id() ?? 1, // Default ID 1 kalau belum login
                ]
            );
        }

        return redirect()->back()->with('success', 'Data stok harian berhasil disimpan!');
    }
}