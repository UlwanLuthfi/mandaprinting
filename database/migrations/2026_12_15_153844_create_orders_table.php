<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique('uq_orders_code');
            $table->string('customer_name', 100);
            $table->string('whatsapp_number', 20);
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedBigInteger('product_variant_id');
            $table->decimal('length_cm', 10, 2)->nullable();
            $table->decimal('width_cm', 10, 2)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('estimated_price', 12, 2);
            $table->text('notes')->nullable();
            $table->string('design_file')->nullable();
            $table->string('design_file_original_name')->nullable();
            $table->enum('status', [
                'Menunggu Konfirmasi',
                'Dikonfirmasi',
                'Diproses',
                'Selesai',
                'Dibatalkan',
            ])->default('Menunggu Konfirmasi');
            $table->timestamps();

            $table->index(['status', 'created_at'], 'idx_orders_status_created');
            $table->index('product_id', 'idx_orders_product');
            $table->foreign(['product_variant_id', 'product_id'], 'fk_orders_variant')
                ->references(['id', 'product_id'])
                ->on('product_variants')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
