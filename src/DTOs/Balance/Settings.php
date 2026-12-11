<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Balance;

/**
 * Balance Setting
 *
 * Options for customizing account balances and payout settings for a Stripe platform’s connected accounts.
 */
final class Settings extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'object',
        'payments',
    ];

    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\BalanceSettingsEnum $object;
    public \StripeSDK\DTOs\Balance\SettingsResourcePayments $payments;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\BalanceSettingsEnum::from($value) : parent::assignMember($name, $value),
            'payments' => $value instanceof \stdClass ? $this->payments = new \StripeSDK\DTOs\Balance\SettingsResourcePayments($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
