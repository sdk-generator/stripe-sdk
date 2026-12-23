<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Promotions, TermsOfService};

final class PaymentPagesCheckoutSessionConsentCollection extends DTO
{
    public ?PaymentPagesCheckoutSessionPaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public ?Promotions $promotions;

    public ?TermsOfService $terms_of_service;
}
