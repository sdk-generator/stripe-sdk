<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * payment_method_options_param
 */
final class KlarnaDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\OptionsKlarnaDTOVariant1\CaptureMethodEnum $capture_method;
    public \StripeSDK\DTOs\OptionsKlarnaDTOVariant1\OnDemandDTO $on_demand;
    public \StripeSDK\Enums\OptionsKlarnaDTOVariant1\PreferredLocaleEnum $preferred_locale;
    public \StripeSDK\Enums\OptionsKlarnaDTOVariant1\FutureUsageEnum $setup_future_usage;
    public \StripeSDK\DTOs\OptionsKlarnaDTOVariant1\OptionsKlarnaDTOVariant1SubscriptionsDTO $subscriptions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\OptionsKlarnaDTOVariant1\CaptureMethodEnum::from($value) : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = \StripeSDK\Enums\OptionsKlarnaDTOVariant1\PreferredLocaleEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsKlarnaDTOVariant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
