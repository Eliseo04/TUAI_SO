<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductFormula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProdukFormulaController extends Controller
{
    public function Index()
    {
        $produk = Product::with('formulas.ingredient')
            ->orderBy('nama_produk')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama_produk,
                'resep' => $p->formulas->map(fn ($f) => [
                    'ingredient_id' => $f->ingredient_id,
                    'nama' => $f->ingredient->nama_ingredient,
                    'takaran' => (float) $f->takaran_gram,
                    'satuan' => $f->ingredient->satuan,
                ])->values(),
            ]);

        $daftarBahanBaku = Ingredient::orderBy('nama_ingredient')
            ->get()
            ->map(fn ($i) => ['id' => $i->id, 'nama' => $i->nama_ingredient, 'satuan' => $i->satuan]);

        return view('Master.Produk&Formula', compact('produk', 'daftarBahanBaku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:100', Rule::unique('products', 'nama_produk')],
            'resep' => ['required', 'array', 'min:1'],
            'resep.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'resep.*.takaran' => ['required', 'numeric', 'min:0.01'],
        ]);

        // Tolak kalau ada ingredient yang sama dipilih 2x di form yang sama
        $ingredientIds = collect($data['resep'])->pluck('ingredient_id');
        if ($ingredientIds->count() !== $ingredientIds->unique()->count()) {
            throw ValidationException::withMessages([
                'resep' => 'Ada bahan baku yang dipilih dobel di satu resep.',
            ]);
        }

        DB::transaction(function () use ($data) {
            $product = Product::create(['nama_produk' => $data['nama_produk']]);

            foreach ($data['resep'] as $row) {
                ProductFormula::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $row['ingredient_id'],
                    'takaran_gram' => $row['takaran'],
                ]);
            }
        });

        return redirect()->route('ProdukFormula')->with('status', 'Produk & resep ditambahkan.');
    }

    public function destroy(Product $product)
    {
        // product_formulas ikut kehapus otomatis (ON DELETE CASCADE).
        // Kalau produk ini sudah pernah tercatat di product_sales (riwayat
        // penjualan), FK di tabel itu menolak hapus — sengaja, biar riwayat
        // audit nggak bisa hilang gara-gara salah pencet.
        try {
            $product->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('ProdukFormula')
                ->with('error', 'Tidak bisa dihapus — produk ini sudah punya riwayat penjualan.');
        }

        return redirect()->route('ProdukFormula')->with('status', 'Produk dihapus.');
    }
}