<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = Reservation::whereIn('status', ['checked_in', 'checked_out', 'confirmed'])->get();
        $methods = ['cash', 'card', 'upi'];

        foreach ($reservations as $index => $reservation) {
            $amount = round($reservation->total_amount * (in_array($reservation->status, ['confirmed', 'checked_in']) ? 0.35 : 0.75), 2);
            $method = $methods[$index % count($methods)];

            Payment::updateOrCreate(
                [
                    'reservation_id' => $reservation->id,
                    'amount' => $amount,
                    'method' => $method,
                    'status' => 'completed',
                ],
                []
            );

            if ($reservation->status === 'checked_out') {
                $remaining = round($reservation->total_amount - $amount, 2);
                if ($remaining > 0) {
                    Payment::updateOrCreate(
                        [
                            'reservation_id' => $reservation->id,
                            'amount' => $remaining,
                            'method' => $methods[($index + 1) % count($methods)],
                            'status' => 'completed',
                        ],
                        []
                    );
                }
            }
        }
    }
}
