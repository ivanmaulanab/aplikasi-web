<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->isAdmin()
            || ($booking->user_id === $user->id && $booking->status === Booking::STATUS_PENDING);
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($booking->status === Booking::STATUS_CANCELLED || $booking->status === Booking::STATUS_REJECTED) {
            return false;
        }

        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $this->update($user, $booking);
    }

    public function review(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}
