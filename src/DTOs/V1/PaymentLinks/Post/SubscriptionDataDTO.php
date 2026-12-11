<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

/**
 * subscription_data_params
 *
 * When creating a subscription, the specified configuration data will be used. There must be at least one line item with a recurring price to use `subscription_data`.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 500,
        ],
    ];

    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\DataMetadataMap $metadata;
    public int $trial_period_days;
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\TrialSettingsDTO $trial_settings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'trial_period_days' => is_int($value) ? $this->trial_period_days = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
