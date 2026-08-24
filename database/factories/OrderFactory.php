<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(50, 500) * 1000;

        return [
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.sprintf('%04d', fake()->unique()->numberBetween(1, 9999)),
            'user_id' => null,
            'customer_name' => fake()->name(),
            'customer_phone' => '09'.fake()->numberBetween(10000000, 99999999),
            'customer_city' => 'دمشق',
            'channel' => 'whatsapp',
            'status' => 'pending',
            'subtotal' => $subtotal,
            'grand_total' => $subtotal,
            'currency' => 'SYP',
            'whatsapp_message' => "مرحباً 👋\nطلب جديد\nرقم الطلب: TEST",
        ];
    }
}
