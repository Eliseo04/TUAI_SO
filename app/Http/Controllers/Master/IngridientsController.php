<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class IngridientsController extends Controller
{
    public function Index()
    {
        $outlet = $this->outlet();

        $bahanBaku = $outlet->ingredients()
            ->orderBy('nama_ingredient')
            ->get()
            ->map(fn ($ingredient) => [
                'id' => $ingredient->id,
                'nama' => $ingredient->nama_ingredient,
                'satuan' => $ingredient->satuan,
                'stok_minimal' => (float) $ingredient->pivot->stok_minimal,
            ]);

        return view('Master.Ingridients', compact('bahanBaku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('ingredients', 'nama_ingredient')],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_minimal' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $ingredient = Ingredient::create([
                'nama_ingredient' => $data['nama'],
                'satuan' => $data['satuan'],
            ]);

            $this->outlet()->ingredients()->attach($ingredient->id, [
                'stok_minimal' => $data['stok_minimal'],
            ]);
        });

        return redirect()->route('Ingridients')->with('status', 'Bahan baku ditambahkan.');
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('ingredients', 'nama_ingredient')->ignore($ingredient->id)],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_minimal' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $ingredient) {
            $ingredient->update([
                'nama_ingredient' => $data['nama'],
                'satuan' => $data['satuan'],
            ]);

            $this->outlet()->ingredients()->syncWithoutDetaching([
                $ingredient->id => ['stok_minimal' => $data['stok_minimal']],
            ]);
        });

        return redirect()->route('Ingridients')->with('status', 'Bahan baku diperbarui.');
    }

    public function destroy(Ingredient $ingredient)
    {
        // Kalau ingredient ini sudah pernah dicatat di daily_stock (riwayat
        // SO), FK di tabel itu akan menolak hapus — sengaja, biar riwayat
        // audit nggak bisa hilang gara-gara salah pencet.
        try {
            $ingredient->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('Ingridients')
                ->with('error', 'Tidak bisa dihapus — bahan baku ini sudah punya riwayat Stok Opname.');
        }

        return redirect()->route('Ingridients')->with('status', 'Bahan baku dihapus.');
    }
}