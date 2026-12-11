<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem;

/**
 * tax_amount_param
 */
final class TaxAmountsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'tax_rate_data',
        'taxable_amount',
    ];

    public int $amount;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\TaxAmountsItem\RateDataDTO $tax_rate_data;
    public \StripeSDK\Enums\TaxabilityReason\TaxAmountEnum $taxability_reason;
    public int $taxable_amount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'taxability_reason' => is_string($value) ? $this->taxability_reason = \StripeSDK\Enums\TaxabilityReason\TaxAmountEnum::from($value) : parent::assignMember($name, $value),
            'taxable_amount' => is_int($value) ? $this->taxable_amount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
