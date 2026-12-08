<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * installment_plan
 */
final class PlanDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public int $count;
    public \StripeSDK\Enums\InstallmentsPlanDTOVariant1\InstallmentsPlanDTOVariant1IntervalEnum $interval;
    public \StripeSDK\Enums\InstallmentsPlanDTOVariant1\InstallmentsPlanDTOVariant1TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'interval' => is_string($value) ? $this->interval = \StripeSDK\Enums\InstallmentsPlanDTOVariant1\InstallmentsPlanDTOVariant1IntervalEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\InstallmentsPlanDTOVariant1\InstallmentsPlanDTOVariant1TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
