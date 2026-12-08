<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * billing_schedules_update_params
 */
final class SchedulesDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'key' => [
            'maxLength' => 200,
        ],
    ];

    public \StripeSDK\Collections\BillingSchedulesDTOVariant1Item\AppliesToCollection $applies_to;
    public \StripeSDK\DTOs\BillingSchedulesDTOVariant1Item\BillUntilDTO $bill_until;
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
