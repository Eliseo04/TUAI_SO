<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    // Barang Terbuang = Stok Akhir - (Stok Awal + Masuk) + Barang Terpakai
    // (lihat Bagian 5.3 dokumen spesifikasi). Cuma dihitung kalau Stok
    // Akhir sudah diisi — sebelum itu, tetap null ("Menunggu").
    // Dipanggil dari BarangMasukController (pas Stok Akhir disimpan) DAN
    // dari InputPenjualanController (pas Barang Terpakai berubah), jadi
    // hasilnya selalu konsisten nggak peduli mana yang diinput duluan.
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
}