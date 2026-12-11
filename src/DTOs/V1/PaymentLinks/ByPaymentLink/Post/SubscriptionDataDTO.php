<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * subscription_data_update_params
 *
 * When creating a subscription, the specified configuration data will be used. There must be at least one line item with a recurring price to use `subscription_data`.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\DataMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public int|\SDKGenerator\Runtime\Clear $trial_period_days;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettingsDTO|\SDKGenerator\Runtime\Clear $trial_settings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\DataMetadataMap($value) : parent::assignMember($name, $value)),
            'trial_period_days' => $value === '' ? $this->trial_period_days = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->trial_period_days = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
