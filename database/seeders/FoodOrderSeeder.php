<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\FoodOrder;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class FoodOrderSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = Reservation::whereIn('status', ['checked_in', 'checked_out', 'confirmed'])->get();
        $foods = Food::where('available', true)->get();

        if ($reservations->isEmpty() || $foods->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'preparing', 'delivered', 'delivered', 'delivered', 'cancelled'];

        for ($index = 0; $index < 72; $index++) {
            $reservation = $reservations[$index % $reservations->count()];
            $food = $foods[($index * 5) % $foods->count()];
            $quantity = 1 + ($index % 3);
            $status = $statuses[$index % count($statuses)];

            if ($reservation->status === 'checked_in' && $status === 'cancelled') {
                $status = 'preparing';
            }

            FoodOrder::updateOrCreate(
                [
                    'reservation_id' => $reservation->id,
                    'food_id' => $food->id,
                    'status' => $status,
                ],
                [
                    'quantity' => $quantity,
                    'total_price' => $food->price * $quantity,
                ]
            );
        }
    }
}
