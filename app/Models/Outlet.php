<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = ['nama_outlet'];

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'outlet_ingredients')
            ->withPivot('stok_minimal')
            ->withTimestamps();
    }

    public function dailyStocks()
    {
        return $this->hasMany(DailyStock::class);
    }

    public function productSales()
    {
        return $this->hasMany(ProductSale::class);
    }
}