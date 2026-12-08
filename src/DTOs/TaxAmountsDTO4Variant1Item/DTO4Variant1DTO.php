<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\TaxAmountsDTO4Variant1Item;

/**
 * tax_amount_param
 */
final class DTO4Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'tax_rate_data',
        'taxable_amount',
    ];

    public int $amount;
    public \StripeSDK\DTOs\TaxAmountsDTO4Variant1Item\RateDataDTO $tax_rate_data;
    public \StripeSDK\Enums\TaxAmountsDTO4Variant1Item\TaxabilityReasonEnum $taxability_reason;
    public int $taxable_amount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'taxability_reason' => is_string($value) ? $this->taxability_reason = \StripeSDK\Enums\TaxAmountsDTO4Variant1Item\TaxabilityReasonEnum::from($value) : parent::assignMember($name, $value),
            'taxable_amount' => is_int($value) ? $this->taxable_amount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
