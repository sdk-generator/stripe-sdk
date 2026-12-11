<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class OptionsKlarnaDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum $capture_method;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\OnDemandDTO $on_demand;
    public \StripeSDK\Enums\PreferredLocale\OptionsKlarnaEnum $preferred_locale;
    public \StripeSDK\Enums\SetupFutureUsage\DebitPaymentMethodOptionsEnum $setup_future_usage;
    public \StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\KlarnaSubscriptionsArray|\SDKGenerator\Runtime\Clear $subscriptions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum::from($value) : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = \StripeSDK\Enums\PreferredLocale\OptionsKlarnaEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\DebitPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
