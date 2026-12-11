<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

/**
 * BillingMeterResourceAggregationSettings
 */
final class MeterResourceAggregationSettings extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'formula',
    ];

    /**
     * Specifies how events are aggregated.
     */
    public \StripeSDK\Enums\FormulaEnum $formula;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'formula' => is_string($value) ? $this->formula = \StripeSDK\Enums\FormulaEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
