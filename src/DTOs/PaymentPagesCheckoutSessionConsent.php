<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Promotions2, TermsOfService2};

final class PaymentPagesCheckoutSessionConsent extends DTO
{
    public ?Promotions2 $promotions;

    public ?TermsOfService2 $terms_of_service;
}
