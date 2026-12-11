<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

/**
 * settlement_timing
 */
final class SettlementTimingDTO extends \SDKGenerator\Runtime\DTO
{
    public int|\SDKGenerator\Runtime\Clear $delay_days_override;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming\StartDayDTO|\SDKGenerator\Runtime\Clear $start_of_day;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'delay_days_override' => $value === '' ? $this->delay_days_override = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->delay_days_override = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
