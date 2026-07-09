<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GuestReservationOutcome extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Reservation $reservation,
        public string $outcome,
        public ?Setting $setting = null,
    ) {
        $this->setting ??= Setting::first();
    }

    public function envelope(): Envelope
    {
        $hotel = $this->setting->company ?? 'Hotel';

        $subject = match ($this->outcome) {
            'confirmed' => "Your reservation is confirmed – {$hotel}",
            'canceled' => "Your reservation was canceled – {$hotel}",
            default => "Reservation update – {$hotel}",
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.booking.guest-outcome',
        );
    }
}
