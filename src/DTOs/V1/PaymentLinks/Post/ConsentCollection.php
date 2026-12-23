<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\ConsentCollection\PaymentMethodReuseAgreement;
use \StripeSDK\Enums\V1\PaymentLinks\Post\{ConsentCollectionPromotions, ConsentCollectionTermsOfService};

final class ConsentCollection extends DTO
{
    public PaymentMethodReuseAgreement $payment_method_reuse_agreement;

    public ConsentCollectionPromotions $promotions;

    public ConsentCollectionTermsOfService $terms_of_service;
}
