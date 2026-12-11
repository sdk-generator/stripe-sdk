<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Card;

/**
 * card_restrictions_update_params
 */
final class CardRestrictionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\BrandsBlockedEnumArray|\SDKGenerator\Runtime\Clear $brands_blocked;
}
