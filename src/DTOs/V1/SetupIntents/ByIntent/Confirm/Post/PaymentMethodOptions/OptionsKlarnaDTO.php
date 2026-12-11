<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * setup_intent_payment_method_options_param
 */
final class OptionsKlarnaDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Format: currency
     */
    public string $currency;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\OnDemandDTO $on_demand;
    public \StripeSDK\Enums\PreferredLocale\OptionsKlarnaEnum $preferred_locale;
    public \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\KlarnaSubscriptionsArray|\SDKGenerator\Runtime\Clear $subscriptions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = \StripeSDK\Enums\PreferredLocale\OptionsKlarnaEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
