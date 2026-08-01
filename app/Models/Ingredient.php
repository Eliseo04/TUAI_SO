<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['nama_ingredient', 'satuan'];

    public function outlets()
    {
        return $this->belongsToMany(Outlet::class, 'outlet_ingredients')
            ->withPivot('stok_minimal')
            ->withTimestamps();
    }

    public function formulas()
    {
        return $this->hasMany(ProductFormula::class);
    }

    public function dailyStocks()
    {
        return $this->hasMany(DailyStock::class);
    }

    public function stokMinimalDi($outletId)
    {
        $pivot = $this->outlets()->where('outlets.id', $outletId)->first();
        return $pivot?->pivot->stok_minimal ?? 0;
    }
}