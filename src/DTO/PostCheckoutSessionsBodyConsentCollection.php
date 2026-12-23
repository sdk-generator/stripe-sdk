<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Promotions, TermsOfService};

final class PostCheckoutSessionsBodyConsentCollection extends DTO
{
    public PostCheckoutSessionsBodyConsentCollectionPaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public Promotions $promotions;

    public TermsOfService $terms_of_service;
}
