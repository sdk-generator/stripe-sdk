<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\InstallmentsPlanDTO3Variant1;

/**
 * installment_plan
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public int $count;
    public \StripeSDK\Enums\InstallmentsPlanDTO3Variant1\InstallmentsPlanDTO3Variant1IntervalEnum $interval;
    public \StripeSDK\Enums\InstallmentsPlanDTO3Variant1\InstallmentsPlanDTO3Variant1TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = \StripeSDK\Enums\InstallmentsPlanDTO3Variant1\InstallmentsPlanDTO3Variant1IntervalEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\InstallmentsPlanDTO3Variant1\InstallmentsPlanDTO3Variant1TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
