<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GuestBookingAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Reservation $reservation,
        public ?Setting $setting = null,
    ) {
        $this->setting ??= Setting::first();
    }

    public function envelope(): Envelope
    {
        $hotel = $this->setting->company ?? 'Hotel';

        return new Envelope(
            subject: "We received your reservation – {$hotel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.booking.guest-acknowledgement',
        );
    }
}
