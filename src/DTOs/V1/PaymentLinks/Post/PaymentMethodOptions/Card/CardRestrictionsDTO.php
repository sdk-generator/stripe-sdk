<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\Card;

/**
 * card_restrictions_params
 */
final class CardRestrictionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\PaymentLinks\Post\PaymentMethodOptions\Card\Restrictions\BrandsBlockedCollection $brands_blocked;
}
