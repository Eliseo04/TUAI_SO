<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    // Outlet aktif — untuk sekarang cuma ada 1 outlet, jadi ambil yang
    // pertama. Kalau nanti Tuai Jaya buka cabang, ini yang perlu diubah
    // jadi outlet yang dipilih user (session/route param).
    protected function outlet()
    {
        return \App\Models\Outlet::firstOrFail();
    }
    // Belum ada sistem login — untuk sekarang pakai user auditor pertama
    // sebagai "yang sedang login". Ganti begitu ada Auth beneran.
    protected function currentUser()
    {
        return \App\Models\User::where('role', 'auditor')->firstOrFail();
    }
}
