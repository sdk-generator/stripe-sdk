<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\FrMealVoucherConecs;

/**
 * display_preference_param
 */
final class DisplayPreferenceDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\V1\PaymentMethodConfigurations\ByConfiguration\Post\FrMealVoucherConecs\DisplayPreference\PreferencePreferenceEnum $preference;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preference' => is_string($value) ? $this->preference = \StripeSDK\Enums\V1\PaymentMethodConfigurations\ByConfiguration\Post\FrMealVoucherConecs\DisplayPreference\PreferencePreferenceEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
