<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Payto;

/**
 * mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public int $amount;
    public \StripeSDK\Enums\Purpose\OptionsPaytoEnum $purpose;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'purpose' => is_string($value) ? $this->purpose = \StripeSDK\Enums\Purpose\OptionsPaytoEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
