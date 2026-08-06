<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(2000, 25000);
        $delivery = fake()->randomElement([0, 400, 600, 800]);

        return [

            'customer_name' => fake()->name(),

            'phone' => '0' . fake()->numerify('5########'),

            'wilaya' => fake()->randomElement([
                'Alger',
                'Oran',
                'Constantine',
                'Sétif',
                'Blida',
                'Annaba',
                'Tlemcen',
                'Batna',
            ]),

            'address' => fake()->streetAddress(),

            'note' => fake()->optional()->sentence(),

            'status' => fake()->randomElement([
                'pending',
                'confirmed',
                'shipped',
                'delivered',
                'cancelled',
            ]),

            'subtotal' => $subtotal,

            'delivery_fee' => $delivery,

            'total' => $subtotal + $delivery,

        ];
    }
}
