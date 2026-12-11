<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post;

/**
 * fixed_amount_update
 *
 * Describes a fixed amount to charge for shipping. Must be present if type is `fixed_amount`.
 */
final class FixedAmountDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptionsMap $currency_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency_options' => $value instanceof \stdClass ? $this->currency_options = new \StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptionsMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
