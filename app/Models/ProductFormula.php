<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductFormula extends Model
{
    use HasFactory;

    protected $table = 'product_formulas';
    protected $primaryKey = 'formula_id';
    protected $guarded = [];
}