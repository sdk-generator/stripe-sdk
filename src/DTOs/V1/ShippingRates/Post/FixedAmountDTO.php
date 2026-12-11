<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\Post;

/**
 * fixed_amount
 *
 * Describes a fixed amount to charge for shipping. Must be present if type is `fixed_amount`.
 */
final class FixedAmountDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'currency',
    ];

    public int $amount;
    /**
     * Format: currency
     */
    public string $currency;
    public \StripeSDK\DTOs\V1\ShippingRates\Post\FixedAmount\CurrencyOptionsMap $currency_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'currency_options' => $value instanceof \stdClass ? $this->currency_options = new \StripeSDK\DTOs\V1\ShippingRates\Post\FixedAmount\CurrencyOptionsMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
