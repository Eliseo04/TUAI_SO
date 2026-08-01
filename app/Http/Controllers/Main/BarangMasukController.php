<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\DailyStock;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function Index()
    {
        $outlet = $this->outlet();
        $tanggal = today();

        $stocks = DailyStock::where('outlet_id', $outlet->id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('ingredient_id');

        $bahanBaku = $outlet->ingredients()
            ->orderBy('nama_ingredient')
            ->get()
            ->map(function ($ingredient) use ($stocks) {
                $stock = $stocks->get($ingredient->id);

                return [
                    'id' => $ingredient->id,
                    'nama' => $ingredient->nama_ingredient,
                    'satuan' => $ingredient->satuan,
                    'stok_minimal' => (float) $ingredient->pivot->stok_minimal,
                    'stok_awal' => $stock?->stok_awal,
                    'stok_masuk' => $stock?->stok_masuk,
                    'barang_masuk_dari' => $stock?->barang_masuk_dari,
                    'stok_akhir' => $stock?->stok_akhir,
                    'stok_awal_masuk' => $stock?->stok_awal_masuk,
                    'barang_terpakai' => $stock?->barang_terpakai ?? 0,
                    'barang_terbuang' => $stock?->barang_terbuang,
                ];
            });

        return view('Main.BarangMasuk', compact('bahanBaku'));
    }

    public function store(Request $request)
    {
        // Input number HTML yang dikosongin kirim string "" (bukan null),
        // yang bikin validasi "numeric" gagal. Diseragamkan dulu jadi null.
        $request->merge([
            'items' => collect($request->input('items', []))->map(
                fn ($item) => array_map(fn ($v) => $v === '' ? null : $v, $item)
            )->toArray(),
        ]);

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'items.*.stok_awal' => ['nullable', 'numeric', 'min:0'],
            'items.*.stok_masuk' => ['nullable', 'numeric', 'min:0'],
            'items.*.barang_masuk_dari' => ['nullable', 'string', 'max:150'],
            'items.*.stok_akhir' => ['nullable', 'numeric', 'min:0'],
        ]);

        $outlet = $this->outlet();
        $tanggal = today();

        foreach ($data['items'] as $item) {
            $row = DailyStock::updateOrCreate(
                [
                    'outlet_id' => $outlet->id,
                    'ingredient_id' => $item['ingredient_id'],
                    'tanggal' => $tanggal,
                ],
                [
                    'stok_awal' => $item['stok_awal'] ?? null,
                    'stok_masuk' => $item['stok_masuk'] ?? null,
                    'barang_masuk_dari' => $item['barang_masuk_dari'] ?? null,
                    'stok_akhir' => $item['stok_akhir'] ?? null,
                    'input_by' => $this->currentUser()->id,
                ]
            );

            $row->refreshBarangTerbuang();
        }

        return redirect()->route('BarangMasuk')->with('status', 'Stok Opname hari ini tersimpan.');
    }
}