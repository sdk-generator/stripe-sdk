<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentPagesCheckoutSessionConsentPromotions, PaymentPagesCheckoutSessionConsentTermsOfService};

final class PaymentPagesCheckoutSessionConsent extends DTO
{
    public ?PaymentPagesCheckoutSessionConsentPromotions $promotions;

    public ?PaymentPagesCheckoutSessionConsentTermsOfService $terms_of_service;
}
