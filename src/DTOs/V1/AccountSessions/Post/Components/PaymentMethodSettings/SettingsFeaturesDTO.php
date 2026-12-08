<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\PaymentMethodSettings;

/**
 * payment_method_settings_features_param
 */
final class SettingsFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $disable_stripe_user_authentication;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'disable_stripe_user_authentication' => is_bool($value) ? $this->disable_stripe_user_authentication = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
