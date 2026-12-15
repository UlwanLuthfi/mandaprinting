<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('title', 150);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('category_id', 'idx_galleries_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
