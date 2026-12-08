<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $guests = User::where('role', 'guest')->orderBy('id')->get();
        $rooms = Room::orderBy('id')->get();

        if ($guests->isEmpty() || $rooms->isEmpty()) {
            return;
        }

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['room_number' => $room->room_number],
                ['status' => 'available']
            );
        }

        for ($index = 0; $index < 48; $index++) {
            $guest = $guests[$index % $guests->count()];
            $room = $rooms[($index * 3) % $rooms->count()];

            if ($index < 6) {
                $status = 'checked_in';
                $checkIn = now()->subDay()->addDays($index % 2);
                $checkOut = now()->addDays(2 + ($index % 3));
            } elseif ($index < 16) {
                $status = 'confirmed';
                $checkIn = now()->addDays(2 + ($index % 7));
                $checkOut = now()->addDays(5 + ($index % 7));
            } elseif ($index < 22) {
                $status = 'pending';
                $checkIn = now()->addDays(7 + ($index % 10));
                $checkOut = now()->addDays(10 + ($index % 10));
            } elseif ($index < 42) {
                $status = 'checked_out';
                $checkIn = now()->subDays(45 - $index);
                $checkOut = now()->subDays(42 - $index);
            } else {
                $status = 'cancelled';
                $checkIn = now()->subDays(20 - ($index - 42));
                $checkOut = now()->subDays(17 - ($index - 42));
            }

            $nights = max(1, $checkIn->diffInDays($checkOut));

            Reservation::updateOrCreate(
                [
                    'user_id' => $guest->id,
                    'room_id' => $room->id,
                    'check_in' => $checkIn->toDateString(),
                    'check_out' => $checkOut->toDateString(),
                ],
                [
                    'guests' => min($room->capacity, 1 + ($index % max(1, $room->capacity))),
                    'status' => $status,
                    'total_amount' => $nights * $room->price_per_night,
                ]
            );
        }

        foreach (Room::whereIn('room_number', ['402', '503'])->get() as $room) {
            Room::updateOrCreate(
                ['room_number' => $room->room_number],
                ['status' => 'maintenance']
            );
        }

        foreach (Reservation::where('status', 'checked_in')->get() as $reservation) {
            Room::updateOrCreate(
                ['id' => $reservation->room_id],
                ['status' => 'occupied']
            );
        }
    }
}
