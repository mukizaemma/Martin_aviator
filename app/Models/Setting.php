<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    public const DEFAULT_PAYMENT_HEADING = 'Our Payment Methods';

    public const DEFAULT_PAYMENT_INTRO = 'We accept payments through the following bank accounts:';

    public const DEFAULT_PAYMENT_SUPPORT_TEXT = 'For payment-related inquiries, contact our support team:';

    /** Icons the admin can pick for a payment method or policy card. */
    public const PAYMENT_ICONS = [
        'fas fa-university' => 'Bank',
        'fas fa-dollar-sign' => 'Dollar',
        'fas fa-money-bill-wave' => 'Cash',
        'fas fa-globe' => 'Globe',
        'fas fa-mobile-alt' => 'Mobile money',
        'fas fa-credit-card' => 'Card',
        'fas fa-wallet' => 'Wallet',
        'fas fa-exchange-alt' => 'Transfer',
        'fas fa-ban' => 'Cancellation',
        'fas fa-laptop-house' => 'Booking',
        'fas fa-file-invoice-dollar' => 'Invoice',
        'fas fa-info-circle' => 'Info',
    ];

    protected $casts = [
        'payment_methods' => 'array',
        'payment_policies' => 'array',
    ];

    public static function defaultPaymentMethods(): array
    {
        return [
            ['icon' => 'fas fa-university', 'label' => 'Bank Account (RWF - Equity)', 'value' => '4032200030584'],
            ['icon' => 'fas fa-dollar-sign', 'label' => 'Bank Account (USD - Equity)', 'value' => '4032200030708'],
            ['icon' => 'fas fa-globe', 'label' => 'SWIFT Code', 'value' => 'EQBLRWRW'],
            ['icon' => 'fas fa-mobile-alt', 'label' => 'Momo Pay', 'value' => '226360 - Martin Aviator Hotel'],
        ];
    }

    public static function defaultPaymentPolicies(): array
    {
        return [
            ['icon' => 'fas fa-ban', 'title' => 'Cancellation Policy', 'text' => 'Free cancellation within 5 days.'],
            ['icon' => 'fas fa-laptop-house', 'title' => 'Booking Channels', 'text' => 'Bookings are accepted only via our website, Booking.com, or listed partners.'],
            ['icon' => 'fas fa-credit-card', 'title' => 'Payment Options', 'text' => 'Payments are only accepted through our official accounts or in person.'],
        ];
    }

    /** Payment methods to show on the site: what the admin saved, else the defaults. */
    public function paymentMethodsList(): array
    {
        return is_array($this->payment_methods) ? $this->payment_methods : self::defaultPaymentMethods();
    }

    public function paymentPoliciesList(): array
    {
        return is_array($this->payment_policies) ? $this->payment_policies : self::defaultPaymentPolicies();
    }
}
