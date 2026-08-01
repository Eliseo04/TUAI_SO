<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IngridientsController extends Controller
{
    public function Index()
    {
        return view ('Master.Ingridients');
    }
}
