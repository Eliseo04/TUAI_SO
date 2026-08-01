<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\DailyStock;
use App\Models\Product;
use App\Models\ProductSale;
use Illuminate\Http\Request;

class InputPenjualanController extends Controller
{
    public function Index()
    {
        $outlet = $this->outlet();
        $tanggal = today();

        $sales = ProductSale::where('outlet_id', $outlet->id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('product_id');

        $produk = Product::orderBy('nama_produk')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama_produk,
                'kategori' => $p->kategori ?? '—',
                'qty_terjual' => $sales->get($p->id)?->qty_terjual,
            ]);

        return view('Main.InputPenjualan', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'items' => collect($request->input('items', []))->map(
                fn ($item) => array_map(fn ($v) => $v === '' ? null : $v, $item)
            )->toArray(),
        ]);

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty_terjual' => ['nullable', 'integer', 'min:0'],
        ]);

        $outlet = $this->outlet();
        $tanggal = today();

        foreach ($data['items'] as $item) {
            if ($item['qty_terjual'] === null) {
                continue; // belum diinput, jangan bikin baris kosong
            }

            ProductSale::updateOrCreate(
                [
                    'outlet_id' => $outlet->id,
                    'product_id' => $item['product_id'],
                    'tanggal' => $tanggal,
                ],
                [
                    'qty_terjual' => $item['qty_terjual'],
                    'input_by' => $this->currentUser()->id,
                ]
            );
        }

        // Ini yang bikin Barang Terpakai & Barang Terbuang di halaman
        // Barang Masuk otomatis ke-update begitu penjualan disimpan.
        DailyStock::recomputeBarangTerpakai($outlet->id, $tanggal);

        return redirect()->route('InputPenjualan')
            ->with('status', 'Penjualan hari ini tersimpan & Barang Terpakai sudah diperbarui.');
    }
}