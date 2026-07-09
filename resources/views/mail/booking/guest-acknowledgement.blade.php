@extends('mail.booking.layout')

@section('content')
    <h1 style="font-size: 20px; margin: 0 0 16px;">We received your reservation</h1>

    <p style="margin: 0 0 16px;">
        Thank you, {{ $reservation->names }}. We have received your booking request at
        <strong>{{ $setting->company ?? 'the hotel' }}</strong>.
        Our team will review it and confirm your stay shortly.
    </p>

    @include('mail.booking._details', ['reservation' => $reservation])

    <p style="margin: 24px 0 0;">
        You do not need to reply to this email. We will contact you once your reservation is confirmed.
    </p>
@endsection
