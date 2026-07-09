<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HotelBookingNotification extends Mailable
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
        $guestName = $this->reservation->names;
        $ref = $this->reservation->id;

        return new Envelope(
            subject: "Room booking – {$guestName} ({$ref})",
            replyTo: [$this->reservation->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.booking.hotel-notification',
        );
    }
}
