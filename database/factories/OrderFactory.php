<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_code' => 'MP-'.now()->format('Ymd').'-'.str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'customer_name' => fake()->name(),
            'whatsapp_number' => '081234567890',
            'product_variant_id' => ProductVariant::factory(),
            'product_id' => fn (array $attributes): int => (int) ProductVariant::query()
                ->findOrFail($attributes['product_variant_id'])
                ->product_id,
            'length_cm' => 200,
            'width_cm' => 100,
            'quantity' => 1,
            'estimated_price' => 50000,
            'notes' => null,
            'design_file' => null,
            'design_file_original_name' => null,
            'status' => OrderStatus::PendingConfirmation,
        ];
    }
}
