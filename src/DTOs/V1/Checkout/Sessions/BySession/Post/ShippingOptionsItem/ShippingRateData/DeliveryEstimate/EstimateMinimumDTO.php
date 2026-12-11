<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptionsItem\ShippingRateData\DeliveryEstimate;

/**
 * delivery_estimate_bound
 */
final class EstimateMinimumDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'unit',
        'value',
    ];

    public \StripeSDK\Enums\Unit\EstimateBoundEnum $unit;
    public int $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'unit' => is_string($value) ? $this->unit = \StripeSDK\Enums\Unit\EstimateBoundEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_int($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
