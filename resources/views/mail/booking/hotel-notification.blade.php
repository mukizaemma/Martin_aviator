@extends('mail.booking.layout')

@section('content')
    <h1 style="font-size: 20px; margin: 0 0 16px;">New room booking request</h1>

    <p style="margin: 0 0 16px;">
        A guest submitted a booking through the website (email channel).
        Review this request in the guest reservations inbox.
    </p>

    @include('mail.booking._details', ['reservation' => $reservation])

    <p style="margin: 24px 0 0; font-size: 13px; color: #555;">
        Payment: Book and pay at the hotel · Confirm via: Email
    </p>
@endsection
