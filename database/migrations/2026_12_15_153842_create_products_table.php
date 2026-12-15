<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('product_name', 150);
            $table->string('slug', 160)->unique('uq_products_slug');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('price_type', ['area', 'unit']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'is_active'], 'idx_products_category_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
