<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained('outlets');
            $table->foreignId('product_id')->constrained('products');
            $table->date('tanggal');
            $table->integer('qty_terjual')->default(0);
            $table->foreignId('input_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->unique(['outlet_id', 'product_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_sales');
    }
};