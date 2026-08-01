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
        $produkDenganResep = [
            'Kopi Susu Gula Aren' => ['kategori' => 'Kopi', 'resep' => [
                ['Biji Kopi Arabika', 18],
                ['Susu UHT Full Cream', 150],
                ['Gula Aren Cair', 20],
            ]],
            'Americano' => ['kategori' => 'Kopi', 'resep' => [
                ['Biji Kopi Arabika', 18],
            ]],
            'Matcha Latte' => ['kategori' => 'Teh', 'resep' => [
                ['Bubuk Matcha', 12],
                ['Susu UHT Full Cream', 180],
            ]],
        ];

        foreach ($produkDenganResep as $namaProduk => $info) {
            $product = Product::firstOrCreate(
                ['nama_produk' => $namaProduk],
                ['kategori' => $info['kategori']]
            );

            foreach ($info['resep'] as [$namaIngredient, $takaran]) {
                ProductFormula::firstOrCreate([
                    'product_id' => $product->id,
                    'ingredient_id' => $ingredientIds[$namaIngredient],
                ], [
                    'takaran_gram' => $takaran,
                ]);
            }
        }

        // Sengaja BELUM punya resep — demonstrasi aturan spesifikasi:
        // Barang Terpakai = 0 selama belum ada formula.
        Product::firstOrCreate(['nama_produk' => 'Cappuccino'], ['kategori' => 'Kopi']);
        Product::firstOrCreate(['nama_produk' => 'Es Teh Manis'], ['kategori' => 'Teh']);
    }
}