<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyStock extends Model
{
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
}