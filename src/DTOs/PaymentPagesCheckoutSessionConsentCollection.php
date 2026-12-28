<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentLinksResourceConsentCollectionPromotions, PaymentLinksResourceConsentCollectionTermsOfService
};

final class PaymentPagesCheckoutSessionConsentCollection extends DTO
{
    public ?PaymentPagesCheckoutSessionPaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public ?PaymentLinksResourceConsentCollectionPromotions $promotions;

    public ?PaymentLinksResourceConsentCollectionTermsOfService $terms_of_service;
}
