<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * payment_method_options_param
 */
final class SofortDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\OptionsSofortDTOVariant1\PreferredLanguageEnum $preferred_language;
    public \StripeSDK\Enums\OptionsSofortDTOVariant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preferred_language' => is_string($value) ? $this->preferred_language = \StripeSDK\Enums\OptionsSofortDTOVariant1\PreferredLanguageEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsSofortDTOVariant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
