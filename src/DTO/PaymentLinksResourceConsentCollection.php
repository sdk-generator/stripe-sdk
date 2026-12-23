<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Promotions, TermsOfService};

final class PaymentLinksResourceConsentCollection extends DTO
{
    public ?PaymentLinksResourcePaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public ?Promotions $promotions;

    public ?TermsOfService $terms_of_service;
}
