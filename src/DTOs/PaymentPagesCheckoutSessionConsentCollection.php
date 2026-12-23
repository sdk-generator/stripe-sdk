<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentPagesCheckoutSessionConsentCollectionPromotions, PaymentPagesCheckoutSessionConsentCollectionTermsOfService
};

final class PaymentPagesCheckoutSessionConsentCollection extends DTO
{
    public ?PaymentPagesCheckoutSessionPaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public ?PaymentPagesCheckoutSessionConsentCollectionPromotions $promotions;

    public ?PaymentPagesCheckoutSessionConsentCollectionTermsOfService $terms_of_service;
}
