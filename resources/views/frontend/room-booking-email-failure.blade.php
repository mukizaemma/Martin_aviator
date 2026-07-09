@extends('layouts.frontbase')

@section('content')

@include('frontend.includes.page-header', [
    'title' => 'Could not send your booking',
    'subtitle' => 'Your reservation was saved, but we could not notify the hotel by email.',
    'pageHeaderSlug' => 'booking',
])

<section class="py-100 rpy-70 bg-white rel z-1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if (session('error'))
                    <div class="alert alert-warning">{{ session('error') }}</div>
                @endif

                <div class="border rounded-3 p-4 bg-light shadow-sm mb-4">
                    <p class="mb-3">
                        Reference <code>#{{ $booking->id }}</code> is saved. Please try sending the hotel notification again,
                        or contact the hotel through WhatsApp instead.
                    </p>
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4">Guest</dt>
                        <dd class="col-sm-8">{{ $booking->names }}</dd>
                        <dt class="col-sm-4">Stay</dt>
                        <dd class="col-sm-8">
                            {{ $booking->checkin->format('D j M Y') }}
                            → {{ $booking->checkout->format('D j M Y') }}
                        </dd>
                    </dl>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <form method="post" action="{{ route('room.booking.email.retry', $booking->public_id) }}">
                        @csrf
                        <button type="submit" class="theme-btn">
                            <i class="far fa-envelope me-2"></i> Retry email
                        </button>
                    </form>

                    @if ($whatsappAvailable)
                        <a class="theme-btn style-two" href="{{ route('room.booking.whatsapp', $booking->public_id) }}">
                            <i class="fab fa-whatsapp me-2"></i> Send via WhatsApp instead
                        </a>
                    @endif
                </div>

                <p class="small text-muted mt-4 mb-0">
                    If the problem continues, call the hotel or email them directly from our contact page.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
