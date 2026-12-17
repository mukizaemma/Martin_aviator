@php
    $brandLogo = ! empty($setting->logo ?? null)
        ? asset('storage/images/' . ltrim($setting->logo, '/'))
        : asset('assets/images/martin-aviator-logo.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="description" content="{{ $setting->keywords ?? '' }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#e89b00">
    <meta name="spa-site-name" content="{{ e($setting->company ?? config('app.name')) }}">

    <!-- Title -->
    <title>{{ $setting->company ?? '' }}</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    
    <!-- Flaticon -->
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-5.14.0.min.css') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <!-- Nice Select -->
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
    <!-- Animate -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <!-- Main Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/brand-martin-aviator.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ma-refresh.css') }}">

</head>
<body class="home-one">
    <div class="page-wrapper">

        <!-- main header -->
        <header class="main-header">
           <div class="header-top-wrap bgc-primary">
               <div class="container">
                   <div class="header-top-single">
                       <div class="header-contact-inline">
                           <ul class="header-contact-list">
                               @if (! empty($setting->phone ?? null))
                               <li>
                                   <a href="tel:{{ preg_replace('/[^\d+]/', '', $setting->phone) }}" class="header-contact-link"><i class="fas fa-phone-alt" aria-hidden="true"></i> {{ $setting->phone }}</a>
                               </li>
                               @endif
                               @if (! empty($setting->email ?? null))
                               <li>
                                   <a href="mailto:{{ $setting->email }}" class="header-contact-link"><i class="fas fa-envelope" aria-hidden="true"></i> <span class="header-contact-text">{{ $setting->email }}</span></a>
                               </li>
                               @endif
                           </ul>
                       </div>
                       <p class="header-airport-tagline">
                           <i class="fas fa-plane-departure" aria-hidden="true"></i> 2 minutes walk from the Kigali international airport exit gate.
                       </p>
                       <div class="header-social-inline">
                           <div class="social-style-two">
                               @if (! empty($setting->facebook ?? null))
                               <a href="{{ $setting->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                               @endif
                               @if (! empty($setting->instagram ?? null))
                               <a href="{{ $setting->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                               @endif
                               @if (! empty($setting->twitter ?? null))
                               <a href="{{ $setting->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                               @endif
                           </div>
                       </div>
                   </div>
               </div>
           </div>
           
            <!--Header-Upper-->
            <div class="header-upper">
                <div class="container clearfix">

                    <div class="header-inner header-inner--balanced rel align-items-center">
                        <div class="logo-outer">
                            <div class="logo"><a href="{{route('home')}}"><img src="{{ $brandLogo }}" alt="{{ $setting->company ?? 'Martin Aviator Hotel' }}" title="{{ $setting->company ?? '' }}" class="ma-brand-logo"></a></div>
                        </div>

                        <div class="nav-outer clearfix">
                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-lg">
                                <div class="navbar-header">
                                   <div class="mobile-logo my-15">
                                       <a href="{{route('home')}}">
                                            <img src="{{ $brandLogo }}" alt="{{ $setting->company ?? 'Martin Aviator Hotel' }}" title="{{ $setting->company ?? '' }}" class="ma-brand-logo">
                                       </a>
                                   </div>
                                   
                                    <!-- Toggle Button -->
                                    <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse" aria-label="Toggle navigation">
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                </div>

                                <div class="navbar-collapse collapse clearfix">

                                    <ul class="navigation clearfix">
                                        <li><a href="{{ route('home') }}">Home</a></li>
                                        <li class="dropdown"><a href="{{ route('rooms') }}">Accommodation</a>
                                            <ul>
                                                <li><a href="{{ route('rooms', ['tab' => 'rooms']) }}">Rooms</a></li>
                                                <li><a href="{{ route('rooms', ['tab' => 'apartments']) }}">Apartments</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="{{ route('dining') }}">Bar &amp; Restaurant</a></li>
                                        <li><a href="{{ route('facilities') }}">Hotel Facilities</a></li>
                                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                                        <li><a href="{{ route('contact') }}">Contact</a></li>
                                        <li class="dropdown"><a href="{{ route('aboutUs') }}">About</a>
                                            <ul>
                                                <li><a href="{{ route('services') }}">Our Services</a></li>
                                                <li><a href="{{ route('aboutUs') }}">Our Team</a></li>
                                                <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                                                <li><a href="{{ route('blogs') }}">Updates</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </nav>
                            <!-- Main Menu End-->
                        </div>
                        
                        
                        <!-- Menu Button -->
                        <div class="menu-btns">
                           <a href="{{ route('room.booking') }}" class="theme-btn style-three" data-no-spa>Book Now <i class="far fa-angle-right"></i></a>
                           
                            <!-- menu sidbar -->
                            {{-- <div class="menu-sidebar">
                                <button>
                                    <img src="assets/images/icons/sidebar-toggler-color.png" alt="Toggler">
                                </button>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->
        </header>
       
       
        <!--Form Back Drop-->
        <div class="form-back-drop"></div>

    <div id="spa-content" data-spa-container>
        @fragment('spa-main')
        @yield('content')
        @endfragment
    </div>

        @unless (request()->routeIs('room.booking', 'room.booking.confirmation', 'room.booking.email', 'room.booking.ota') || View::hasSection('hide_amenities_band'))
            @include('frontend.includes.amenities-band')
        @endunless
       
        <!-- footer area start -->
        <footer class="main-footer rel z-1 ma-footer-gold ma-footer">
            <div class="container">
                <div class="row g-5 ma-footer__grid">
                    <div class="col-lg-3 col-md-12">
                        <div class="footer-widget widget_about">
                            <h4 class="footer-title">{{ $setting->company ?? 'Martin Aviator Hotel' }}</h4>
                            <p class="ma-footer__about">
                                Close to the airport, designed for international guests — comfort, calm, and a genuine welcome after every journey.
                            </p>
                            <ul class="contact-list ma-footer__contact">
                                @if (! empty($setting->phone ?? null))
                                <li><i class="fas fa-phone-alt" aria-hidden="true"></i> <a href="tel:{{ preg_replace('/[^\d+]/', '', $setting->phone) }}">{{ $setting->phone }}</a></li>
                                @endif
                                @if (! empty($setting->email ?? null))
                                <li><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                                @endif
                                <li><i class="fas fa-plane-departure" aria-hidden="true"></i> <span>2 minutes walk from Kigali International Airport</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="footer-widget widget_nav_menu">
                            <h4 class="footer-title">Explore</h4>
                            <ul class="list-style-one">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('rooms') }}">Accommodation</a></li>
                                <li><a href="{{ route('dining') }}">Bar &amp; Restaurant</a></li>
                                <li><a href="{{ route('gallery') }}">Gallery</a></li>
                                <li><a href="{{ route('aboutUs') }}">About Us</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="footer-widget widget_nav_menu">
                            <h4 class="footer-title">Facilities</h4>
                            <ul class="list-style-one">
                                @forelse (($facilities ?? collect()) as $facility)
                                <li><a href="{{ route('facilitySingle',['slug'=>$facility->slug]) }}">{{ $facility->title }}</a></li>
                                @empty
                                <li><a href="{{ route('facilities') }}">All facilities</a></li>
                                <li><a href="{{ route('services') }}">Our services</a></li>
                                <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="footer-widget ma-footer__book">
                            @include('frontend.includes.booking-channels-grid', ['compact' => false, 'showReviews' => false])
                        </div>
                    </div>
                </div>

                @php
                    $tripadvisorUrl = trim((string) ($setting->url_tripadvisor ?? ''));
                    $googleReviewsUrl = trim((string) ($setting->url_google_business ?? ''));
                @endphp
                <div class="ma-footer__strip">
                    <div class="ma-footer__strip-item">
                        <span class="ma-footer__strip-label">Follow us</span>
                        <div class="social-style-one">
                            @if (! empty($setting->facebook ?? null))
                            <a href="{{ $setting->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if (! empty($setting->instagram ?? null))
                            <a href="{{ $setting->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if (! empty($setting->twitter ?? null))
                            <a href="{{ $setting->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            @endif
                        </div>
                    </div>
                    @if ($tripadvisorUrl !== '' || $googleReviewsUrl !== '')
                    <div class="ma-footer__strip-item">
                        <span class="ma-footer__strip-label">Reviews</span>
                        <div class="ma-footer__reviews">
                            @if ($tripadvisorUrl !== '')
                            <a href="{{ $tripadvisorUrl }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-tripadvisor" aria-hidden="true"></i> TripAdvisor</a>
                            @endif
                            @if ($googleReviewsUrl !== '')
                            <a href="{{ $googleReviewsUrl }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-google" aria-hidden="true"></i> Google</a>
                            @endif
                        </div>
                    </div>
                    @endif
                    <div class="ma-footer__strip-item">
                        <span class="ma-footer__strip-label">We accept</span>
                        <img src="{{ asset('assets/images/payment1.png') }}" alt="Accepted cards and mobile money" class="ma-footer__payments-img">
                    </div>
                </div>
            </div>
            <div class="footer-bottom ma-footer__bottom">
                <div class="container">
                    <div class="ma-footer__bottom-inner">
                        <a href="{{ route('home') }}" class="ma-footer__logo-chip" aria-label="{{ $setting->company ?? 'Martin Aviator Hotel' }} home">
                            <img src="{{ $brandLogo }}" alt="{{ $setting->company ?? 'Martin Aviator Hotel' }}" class="ma-footer-logo">
                        </a>
                        <p class="copyright-text mb-0">© {{ date('Y') }} <a href="{{ route('home') }}">{{ $setting->company ?? 'Martin Aviator Hotel' }}</a>. All rights reserved.</p>
                        <ul class="footer-bottom-nav mb-0">
                            <li><a href="https://iremetech.com" target="_blank" rel="noopener noreferrer">Developed by Ireme Technologies</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer area end -->
        
        
        @include('frontend.includes.whatsapp-float')

        <!-- Scroll Top Button -->
        <button class="scroll-top scroll-to-target" data-target="html"><span class="fas fa-angle-double-up"></span></button>

    </div>
    <!--End pagewrapper-->
   
    
    <!-- Jquery -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}" defer></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}" defer></script>
    <!-- Slick (home hero + carousels) -->
    <script src="{{ asset('assets/js/slick.min.js') }}" defer></script>
    <!-- Nice Select -->
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}" defer></script>
    <!-- Image Loader (gallery masonry) -->
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}" defer></script>
    <!-- Isotope -->
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}" defer></script>
    <!--  WOW Animation -->
    <script src="{{ asset('assets/js/wow.min.js') }}" defer></script>
    <!-- Custom script -->
    <script src="{{ asset('assets/js/script.js') }}" defer></script>
    <script src="{{ asset('assets/js/dual-currency.js') }}" defer></script>
    <script src="{{ asset('assets/js/booking-room-persist.js') }}" defer></script>
    <script src="{{ asset('assets/js/parallax-bg.js') }}" defer></script>
    <script src="{{ asset('assets/js/ma-spa-nav.js') }}" defer></script>
    <script src="{{ asset('assets/js/gallery-page.js') }}" defer></script>
    <script src="{{ asset('assets/js/lazy-media.js') }}" defer></script>
    @stack('frontend-scripts')

</body>
</html>