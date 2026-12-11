<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;

/**
 * subscription_payment_method_options_param
 */
final class OptionsPixDTO extends \SDKGenerator\Runtime\DTO
{
    public int $expires_after_seconds;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Pix\MandateOptionsDTO $mandate_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expires_after_seconds' => is_int($value) ? $this->expires_after_seconds = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
