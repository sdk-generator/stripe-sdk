<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ConsentCollection\PaymentMethodReuseAgreement;
use \StripeSDK\Enums\{Promotions, TermsOfService};

final class ConsentCollection extends DTO
{
    public PaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public Promotions $promotions;

    public TermsOfService $terms_of_service;
}
