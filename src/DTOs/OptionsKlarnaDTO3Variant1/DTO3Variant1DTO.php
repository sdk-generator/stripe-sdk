<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKlarnaDTO3Variant1;

/**
 * payment_method_options_param
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\CaptureMethodEnum $capture_method;
    public \StripeSDK\DTOs\OptionsKlarnaDTO3Variant1\OnDemandDTO $on_demand;
    public \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\PreferredLocaleEnum $preferred_locale;
    public \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\FutureUsageEnum $setup_future_usage;
    public \StripeSDK\DTOs\OptionsKlarnaDTO3Variant1\OptionsKlarnaDTO3Variant1SubscriptionsDTO $subscriptions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\CaptureMethodEnum::from($value) : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\PreferredLocaleEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsKlarnaDTO3Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
