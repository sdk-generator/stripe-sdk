<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post;

/**
 * payments
 *
 * Settings that apply to the [Payments Balance](https://docs.stripe.com/api/balance).
 */
final class BalanceSettingsPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $debit_negative_balances;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\PaymentsPayoutsDTO $payouts;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTimingDTO $settlement_timing;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'debit_negative_balances' => is_bool($value) ? $this->debit_negative_balances = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
