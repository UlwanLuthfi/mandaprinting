<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('variant_name', 100);
            $table->decimal('price', 12, 2);
            $table->string('unit', 20);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['product_id', 'variant_name'], 'uq_variants_product_name');
            $table->unique(['id', 'product_id'], 'uq_variants_id_product');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
