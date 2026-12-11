<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Post;

/**
 * price_data_without_product_with_metadata
 *
 * Data used to generate a new [Price](https://docs.stripe.com/api/prices) object. This Price will be set as the default price for this product.
 */
final class PriceDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currency',
    ];

    /**
     * Format: currency
     */
    public string $currency;
    public \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptionsMap $currency_options;
    public \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\UnitAmountDTO $custom_unit_amount;
    public \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\DataRecurringDTO $recurring;
    public \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum $tax_behavior;
    public int $unit_amount;
    /**
     * Format: decimal
     */
    public string $unit_amount_decimal;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'currency_options' => $value instanceof \stdClass ? $this->currency_options = new \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptionsMap($value) : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'tax_behavior' => is_string($value) ? $this->tax_behavior = \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum::from($value) : parent::assignMember($name, $value),
            'unit_amount' => is_int($value) ? $this->unit_amount = $value : parent::assignMember($name, $value),
            'unit_amount_decimal' => is_string($value) ? $this->unit_amount_decimal = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
