<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nama_produk', 'kategori'];

    public function formulas()
    {
        return $this->hasMany(ProductFormula::class);
    }

    public function sales()
    {
        return $this->hasMany(ProductSale::class);
    }
}