<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel pivot: bahan baku itu master data global (nama, satuan),
// tapi "Stok Minimal" nilainya khusus per outlet — makanya disimpan
// di sini, bukan di tabel ingredients langsung.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlet_ingredients', function (Blueprint $table) {
            $table->foreignId('outlet_id')->constrained('outlets')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('stok_minimal', 10, 2)->default(0);
            $table->timestamps();

            $table->primary(['outlet_id', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outlet_ingredients');
    }
};