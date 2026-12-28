<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\ConsentCollection\PaymentMethodReuseAgreement;
use \StripeSDK\Enums\{
    PaymentLinksResourceConsentCollectionPromotions, PaymentLinksResourceConsentCollectionTermsOfService
};

final class ConsentCollection extends DTO
{
    public PaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public PaymentLinksResourceConsentCollectionPromotions $promotions;

    public PaymentLinksResourceConsentCollectionTermsOfService $terms_of_service;
}
