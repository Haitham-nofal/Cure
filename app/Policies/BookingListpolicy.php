<?php

namespace App\Policies;

use App\Models\User;
use App\Models\booking;
use Illuminate\Auth\Access\Response;

class BookingListpolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }
  public function feedback(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }
  public function support(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }
  public function cancel(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }
  public function bookingAgain(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }
  public function reschedule(User $user, booking $booking): bool
    {
        return $user->id === $booking->patient_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, booking $booking): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, booking $booking): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, booking $booking): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, booking $booking): bool
    {
        return false;
    }
}
