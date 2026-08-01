<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProdukFormulaController extends Controller
{
    public function Index()
    {
        return view ('Master.Produk&Formula');
    }
}
