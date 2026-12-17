<section class="services-area-four pt-80 rpt-60 pb-90 rpb-60 rel z-2">
    <div class="container">
        <div class="row gap-80 justify-content-between align-items-center">
            <div class="col-lg-5">
                <div class="activity-left-content mb-40 rmb-55 wow fadeInUp delay-0-2s">
                    @php
                        $paymentMethods = $setting ? $setting->paymentMethodsList() : \App\Models\Setting::defaultPaymentMethods();
                        $paymentPolicies = $setting ? $setting->paymentPoliciesList() : \App\Models\Setting::defaultPaymentPolicies();
                        $paymentIntro = $setting->payment_intro ?? \App\Models\Setting::DEFAULT_PAYMENT_INTRO;
                        $paymentSupport = $setting->payment_support_text ?? \App\Models\Setting::DEFAULT_PAYMENT_SUPPORT_TEXT;
                    @endphp
                    <div class="payment-details wow fadeInUp delay-0-3s">
                        <h2>{{ filled($setting->payment_heading ?? null) ? $setting->payment_heading : \App\Models\Setting::DEFAULT_PAYMENT_HEADING }}</h2>
                        @if (filled($paymentIntro))
                            <p>{{ $paymentIntro }}</p>
                        @endif
                        @if (count($paymentMethods))
                            <ul class="payment-list">
                                @foreach ($paymentMethods as $method)
                                    <li><i class="{{ $method['icon'] ?? 'fas fa-university' }}"></i> @if (filled($method['label'] ?? null))<strong>{{ $method['label'] }}:</strong>@endif {{ $method['value'] ?? '' }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if (filled($paymentSupport))
                            <p><strong>{{ $paymentSupport }}</strong></p>
                        @endif
                        <ul class="contact-list">
                            <li><i class="fas fa-phone-alt"></i> Phone: <a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></li>
                            <li><i class="fas fa-envelope"></i> Email: <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                        </ul>
                    </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row gap-50">
                    @foreach ($paymentPolicies as $policy)
                        <div class="col-lg-4 col-6 col-small">
                            <div class="service-item style-two wow fadeInUp delay-0-{{ min(3 + $loop->index, 9) }}s">
                                <div class="icon">
                                    <i class="{{ $policy['icon'] ?? 'fas fa-info-circle' }}"></i>
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('rooms') }}">{{ $policy['title'] ?? '' }}</a></h4>
                                    <p>{{ $policy['text'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>