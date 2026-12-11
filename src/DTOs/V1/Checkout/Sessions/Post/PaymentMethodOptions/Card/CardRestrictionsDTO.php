<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card;

/**
 * restrictions_param
 */
final class CardRestrictionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\BrandsBlockedEnumArray $brands_blocked;
    public \StripeSDK\Collections\FundingTypesBlockedEnumArray $funding_types_blocked;
}
