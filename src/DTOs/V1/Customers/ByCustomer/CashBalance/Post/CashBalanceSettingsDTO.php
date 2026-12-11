<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance\Post;

/**
 * balance_settings_param
 *
 * A hash of settings for this cash balance.
 */
final class CashBalanceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\ReconciliationMode\CashBalanceSettingsEnum $reconciliation_mode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reconciliation_mode' => is_string($value) ? $this->reconciliation_mode = \StripeSDK\Enums\ReconciliationMode\CashBalanceSettingsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
