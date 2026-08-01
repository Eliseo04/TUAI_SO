<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductFormula;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Users ----------
        // Belum ada halaman login/auth — user ini dipakai sebagai
        // "current user" sementara (lihat catatan di controller nanti).
        $tole = User::firstOrCreate(
            ['email' => 'tole@tuaijaya.test'],
            ['name' => 'Tole', 'password' => bcrypt('password'), 'role' => 'auditor']
        );
        User::firstOrCreate(
            ['email' => 'owner@tuaijaya.test'],
            ['name' => 'Owner', 'password' => bcrypt('password'), 'role' => 'admin']
        );

        // ---------- Outlet ----------
        $outlet = Outlet::firstOrCreate(['nama_outlet' => 'Tuai Jaya — Outlet Utama']);

        // ---------- Ingredients (+ stok minimal per outlet) ----------
        $ingredients = [
            ['nama_ingredient' => 'Biji Kopi Arabika',   'satuan' => 'gram', 'stok_minimal' => 500],
            ['nama_ingredient' => 'Susu UHT Full Cream', 'satuan' => 'ml',   'stok_minimal' => 3000],
            ['nama_ingredient' => 'Gula Aren Cair',      'satuan' => 'ml',   'stok_minimal' => 1000],
            ['nama_ingredient' => 'Daun Teh Hitam',      'satuan' => 'gram', 'stok_minimal' => 300],
            ['nama_ingredient' => 'Bubuk Matcha',        'satuan' => 'gram', 'stok_minimal' => 200],
        ];

        $ingredientIds = [];
        foreach ($ingredients as $data) {
            $ingredient = Ingredient::firstOrCreate(
                ['nama_ingredient' => $data['nama_ingredient']],
                ['satuan' => $data['satuan']]
            );
            $outlet->ingredients()->syncWithoutDetaching([
                $ingredient->id => ['stok_minimal' => $data['stok_minimal']],
            ]);
            $ingredientIds[$data['nama_ingredient']] = $ingredient->id;
        }

        // ---------- Products + Formula ----------
        // Cappuccino & Es Teh Manis sengaja BELUM punya resep — demonstrasi
        // aturan spesifikasi: Barang Terpakai = 0 selama belum ada formula.
        $produkDenganResep = [
            'Kopi Susu Gula Aren' => [
                ['Biji Kopi Arabika', 18],
                ['Susu UHT Full Cream', 150],
                ['Gula Aren Cair', 20],
            ],
            'Americano' => [
                ['Biji Kopi Arabika', 18],
            ],
            'Matcha Latte' => [
                ['Bubuk Matcha', 12],
                ['Susu UHT Full Cream', 180],
            ],
        ];

        foreach ($produkDenganResep as $namaProduk => $resep) {
            $product = Product::firstOrCreate(['nama_produk' => $namaProduk]);

            foreach ($resep as [$namaIngredient, $takaran]) {
                ProductFormula::firstOrCreate([
                    'product_id' => $product->id,
                    'ingredient_id' => $ingredientIds[$namaIngredient],
                ], [
                    'takaran_gram' => $takaran,
                ]);
            }
        }

        foreach (['Cappuccino', 'Es Teh Manis'] as $namaProduk) {
            Product::firstOrCreate(['nama_produk' => $namaProduk]);
        }
    }
}