<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post;

/**
 * subscription_data_update_params
 *
 * When creating a subscription or subscription schedule, the specified configuration data will be used. There must be at least one line item with a recurring price for a subscription or subscription schedule to be created. A subscription schedule is created if `subscription_data[effective_date]` is present and in the future, otherwise a subscription is created.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 500,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\EffectiveDateDTO|\SDKGenerator\Runtime\Clear $effective_date;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\DataMetadataMap $metadata;
    public int|\SDKGenerator\Runtime\Clear $trial_period_days;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => $value === '' ? $this->description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->description = $value : parent::assignMember($name, $value)),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'trial_period_days' => $value === '' ? $this->trial_period_days = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->trial_period_days = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
