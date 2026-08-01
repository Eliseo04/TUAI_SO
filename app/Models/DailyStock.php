<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DailyStock extends Model
{
    protected $table = 'daily_stock';

    protected $fillable = [
        'outlet_id', 'ingredient_id', 'tanggal',
        'stok_awal', 'stok_masuk', 'barang_masuk_dari',
        'barang_terpakai', 'barang_terbuang', 'stok_akhir', 'input_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function inputBy()
    {
        return $this->belongsTo(User::class, 'input_by');
    }

    public function getStokAwalMasukAttribute()
    {
        if ($this->stok_awal !== null && $this->stok_masuk !== null) {
            return $this->stok_awal + $this->stok_masuk;
        }
        return $this->stok_awal ?? $this->stok_masuk;
    }

    public function refreshBarangTerbuang(): void
    {
        if ($this->stok_akhir === null) {
            $this->barang_terbuang = null;
        } else {
            $awalMasuk = $this->stok_awal_masuk ?? 0;
            $terpakai = $this->barang_terpakai ?? 0;
            $this->barang_terbuang = $this->stok_akhir - $awalMasuk + $terpakai;
        }
        $this->save();
    }

    // Inti Bagian 5.2 dokumen spesifikasi: hitung ulang Barang Terpakai
    // SEMUA bahan baku outlet ini, untuk 1 tanggal, berdasarkan seluruh
    // product_sales hari itu dikali takaran di product_formulas.
    // Ingredient yang belum punya formula produk manapun otomatis dapet 0
    // (bukan di-skip) — itu sengaja, sesuai aturan di dokumen spesifikasi.
    public static function recomputeBarangTerpakai(int $outletId, $tanggal): void
    {
        $outlet = Outlet::findOrFail($outletId);

        $terpakaiPerIngredient = DB::table('product_sales')
            ->join('product_formulas', 'product_sales.product_id', '=', 'product_formulas.product_id')
            ->where('product_sales.outlet_id', $outletId)
            ->where('product_sales.tanggal', $tanggal)
            ->selectRaw('product_formulas.ingredient_id, SUM(product_formulas.takaran_gram * product_sales.qty_terjual) as total')
            ->groupBy('product_formulas.ingredient_id')
            ->pluck('total', 'ingredient_id');

        foreach ($outlet->ingredients as $ingredient) {
            $terpakai = (float) ($terpakaiPerIngredient[$ingredient->id] ?? 0);

            $row = static::firstOrNew([
                'outlet_id' => $outletId,
                'ingredient_id' => $ingredient->id,
                'tanggal' => $tanggal,
            ]);
            $row->barang_terpakai = $terpakai;
            $row->save();
            $row->refreshBarangTerbuang();
        }
    }
}