<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

/**
 * payouts
 */
final class PaymentsPayoutsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'statement_descriptor' => [
            'maxLength' => 22,
        ],
    ];

    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\ByCurrencyMap|\SDKGenerator\Runtime\Clear $automatic_transfer_rules_by_currency;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\MinimumBalanceByCurrencyMap\ByCurrencyMap|\SDKGenerator\Runtime\Clear $minimum_balance_by_currency;
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\PayoutsScheduleDTO $schedule;
    public string $statement_descriptor {
        set {
            $this->assigning('statement_descriptor', $value);
            $this->statement_descriptor = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'automatic_transfer_rules_by_currency' => $value === '' ? $this->automatic_transfer_rules_by_currency = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->automatic_transfer_rules_by_currency = new \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\ByCurrencyMap($value) : parent::assignMember($name, $value)),
            'minimum_balance_by_currency' => $value === '' ? $this->minimum_balance_by_currency = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->minimum_balance_by_currency = new \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts\MinimumBalanceByCurrencyMap\ByCurrencyMap($value) : parent::assignMember($name, $value)),
            'statement_descriptor' => is_string($value) ? $this->statement_descriptor = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
