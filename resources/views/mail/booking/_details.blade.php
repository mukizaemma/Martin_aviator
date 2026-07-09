@php
    $lines = is_array($reservation->line_items) ? $reservation->line_items : [];
@endphp

<p style="margin: 0 0 16px;"><strong>Reference:</strong> #{{ $reservation->id }}</p>

<p style="margin: 0 0 8px;"><strong>Stay</strong><br>
{{ $reservation->checkin->format('D j M Y') }} → {{ $reservation->checkout->format('D j M Y') }}
({{ $reservation->nights }} night(s))</p>

<p style="margin: 0 0 8px;"><strong>Guests</strong><br>
{{ $reservation->adults }} adult(s), {{ $reservation->children }} child(ren), {{ $reservation->rooms }} room(s)</p>

@if (count($lines) > 0)
    <p style="margin: 16px 0 8px;"><strong>Rooms</strong></p>
    <ul style="margin: 0 0 16px; padding-left: 20px;">
        @foreach ($lines as $line)
            <li>
                {{ $line['room_name'] ?? 'Room' }}
                — {{ $line['check_in'] ?? '' }} → {{ $line['check_out'] ?? '' }}
                @if (!empty($line['line_total']) && (float) $line['line_total'] > 0)
                    — ${{ number_format((float) $line['line_total'], 2) }}
                @endif
            </li>
        @endforeach
    </ul>
@elseif ($reservation->room)
    <p style="margin: 0 0 8px;"><strong>Room</strong><br>{{ $reservation->room->roomName }}</p>
@endif

@if ($reservation->total > 0)
    <p style="margin: 0 0 16px;"><strong>Estimated total:</strong> ${{ number_format((float) $reservation->total, 2) }}</p>
@endif

<p style="margin: 0 0 8px;"><strong>Guest</strong><br>
{{ $reservation->names }}<br>
{{ $reservation->phone }}<br>
{{ $reservation->email }}<br>
{{ $reservation->address }}</p>

@if ($reservation->description)
    <p style="margin: 16px 0 8px;"><strong>Special request</strong><br>{{ $reservation->description }}</p>
@endif

<p style="margin: 16px 0 0; font-size: 13px; color: #555;">
    Airport pickup: {{ $reservation->airport_pickup ? 'Yes' : 'No' }} ·
    Airport drop-off: {{ $reservation->airport_dropoff ? 'Yes' : 'No' }}
</p>
