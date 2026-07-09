<?php

namespace App\Services;

use App\Mail\GuestBookingAcknowledgement;
use App\Mail\GuestReservationOutcome;
use App\Mail\HotelBookingNotification;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingNotificationService
{
    public function sendHotelNotification(Reservation $reservation, ?Setting $setting = null): void
    {
        $setting ??= Setting::first();
        $hotelEmail = trim((string) ($setting->email ?? ''));

        if ($hotelEmail === '') {
            throw new \RuntimeException('Hotel email is not configured.');
        }

        Mail::to($hotelEmail)->send(new HotelBookingNotification($reservation, $setting));
    }

    public function sendGuestAcknowledgement(Reservation $reservation, ?Setting $setting = null): void
    {
        $setting ??= Setting::first();

        Mail::to($reservation->email)->send(new GuestBookingAcknowledgement($reservation, $setting));
    }

    public function sendGuestOutcome(Reservation $reservation, string $outcome, ?Setting $setting = null): void
    {
        $setting ??= Setting::first();

        try {
            Mail::to($reservation->email)->send(new GuestReservationOutcome($reservation, $outcome, $setting));
        } catch (\Throwable $e) {
            Log::error('Failed to send guest reservation outcome email', [
                'reservation_id' => $reservation->id,
                'outcome' => $outcome,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * @return 'confirmed'|'canceled'|null
     */
    public function outcomeForStatus(string $status): ?string
    {
        return match ($status) {
            'confirmed' => 'confirmed',
            'canceled' => 'canceled',
            default => null,
        };
    }
}
