<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained('outlets');
            $table->foreignId('ingredient_id')->constrained('ingredients');
            $table->date('tanggal');

            $table->decimal('stok_awal', 10, 2)->nullable();
            $table->decimal('stok_masuk', 10, 2)->nullable();

            // Deviasi dari dokumen spesifikasi awal (di situ combobox
            // Gudang/NonGudang) — mengikuti BarangMasuk.blade.php yang
            // sudah dibuat Eka: nama supplier ditulis bebas.
            $table->string('barang_masuk_dari', 150)->nullable();

            $table->decimal('barang_terpakai', 10, 2)->nullable();
            $table->decimal('barang_terbuang', 10, 2)->nullable();
            $table->decimal('stok_akhir', 10, 2)->nullable();

            $table->foreignId('input_by')->nullable()->constrained('users');
            $table->timestamps();

            // Satu baris per bahan baku, per outlet, per hari — supaya
            // input berulang di hari yang sama meng-update, bukan menumpuk.
            $table->unique(['outlet_id', 'ingredient_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stock');
    }
};