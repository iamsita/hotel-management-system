<?php

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

test('a guest cannot exceed room capacity when booking', function () {
    $guest = User::factory()->create(['role' => 'guest']);
    $room = Room::factory()->create([
        'status' => 'available',
        'capacity' => 2,
        'price_per_night' => 100,
    ]);

    $response = $this->actingAs($guest)->post(route('guest.book'), [
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow()->toDateString(),
        'check_out' => Carbon::tomorrow()->addDays(2)->toDateString(),
        'guests' => 3,
    ]);

    $response->assertSessionHasErrors('guests');
    $this->assertDatabaseCount('reservations', 0);
});

test('double bookings are rejected for overlapping dates', function () {
    $guest = User::factory()->create(['role' => 'guest']);
    $otherGuest = User::factory()->create(['role' => 'guest']);
    $room = Room::factory()->create(['status' => 'available', 'capacity' => 4]);

    Reservation::create([
        'user_id' => $otherGuest->id,
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(3),
        'guests' => 2,
        'status' => 'confirmed',
        'total_amount' => 300,
    ]);

    $response = $this->actingAs($guest)->post(route('guest.book'), [
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow()->addDay()->toDateString(),
        'check_out' => Carbon::tomorrow()->addDays(2)->toDateString(),
        'guests' => 2,
    ]);

    $response->assertSessionHasErrors('booking');
    $this->assertDatabaseCount('reservations', 1);
});

test('a guest can cancel their own pending reservation', function () {
    $guest = User::factory()->create(['role' => 'guest']);
    $room = Room::factory()->create(['status' => 'occupied']);
    $reservation = Reservation::create([
        'user_id' => $guest->id,
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(2),
        'guests' => 1,
        'status' => 'pending',
        'total_amount' => 200,
    ]);

    $this->actingAs($guest)
        ->post(route('guest.reservation.cancel', $reservation))
        ->assertRedirect();

    $this->assertDatabaseHas('reservations', [
        'id' => $reservation->id,
        'status' => 'cancelled',
    ]);
    $this->assertDatabaseHas('rooms', [
        'id' => $room->id,
        'status' => 'available',
    ]);
});

test('a guest cannot cancel another guest reservation', function () {
    $owner = User::factory()->create(['role' => 'guest']);
    $other = User::factory()->create(['role' => 'guest']);
    $room = Room::factory()->create(['status' => 'available']);
    $reservation = Reservation::create([
        'user_id' => $owner->id,
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(2),
        'guests' => 1,
        'status' => 'pending',
        'total_amount' => 200,
    ]);

    $this->actingAs($other)
        ->post(route('guest.reservation.cancel', $reservation))
        ->assertForbidden();
});

test('an active room cannot be deleted', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $guest = User::factory()->create(['role' => 'guest']);
    $room = Room::factory()->create(['status' => 'occupied']);
    Reservation::create([
        'user_id' => $guest->id,
        'room_id' => $room->id,
        'check_in' => Carbon::today(),
        'check_out' => Carbon::tomorrow(),
        'guests' => 1,
        'status' => 'checked_in',
        'total_amount' => 100,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.rooms.destroy', $room))
        ->assertSessionHasErrors('room');

    $this->assertDatabaseHas('rooms', ['id' => $room->id]);
});
