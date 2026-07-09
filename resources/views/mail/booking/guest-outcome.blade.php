@extends('mail.booking.layout')

@section('content')
    @if ($outcome === 'confirmed')
        <h1 style="font-size: 20px; margin: 0 0 16px;">Your reservation is confirmed</h1>
        <p style="margin: 0 0 16px;">
            Good news, {{ $reservation->names }}. Your stay at
            <strong>{{ $setting->company ?? 'the hotel' }}</strong> is confirmed.
        </p>
    @elseif ($outcome === 'canceled')
        <h1 style="font-size: 20px; margin: 0 0 16px;">Your reservation was canceled</h1>
        <p style="margin: 0 0 16px;">
            Hello {{ $reservation->names }}, we are unable to confirm your requested stay at
            <strong>{{ $setting->company ?? 'the hotel' }}</strong>.
            If you would like to book different dates or rooms, please submit a new request on our website
            or contact us directly.
        </p>
    @else
        <h1 style="font-size: 20px; margin: 0 0 16px;">Reservation update</h1>
        <p style="margin: 0 0 16px;">
            Hello {{ $reservation->names }}, there is an update regarding your reservation at
            <strong>{{ $setting->company ?? 'the hotel' }}</strong>.
        </p>
    @endif

    @include('mail.booking._details', ['reservation' => $reservation])

    @if ($outcome === 'confirmed')
        <p style="margin: 24px 0 0;">
            We look forward to welcoming you. If your plans change, please let us know as soon as possible.
        </p>
    @endif
@endsection
