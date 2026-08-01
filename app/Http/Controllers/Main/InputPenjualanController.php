<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InputPenjualanController extends Controller
{
    public function Index()
    {
        return view ('Main.InputPenjualan');
    }
}
