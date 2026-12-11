<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\ItemsItem;

/**
 * item_billing_thresholds_param
 */
final class BillingThresholdsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'usage_gte',
    ];

    public int $usage_gte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'usage_gte' => is_int($value) ? $this->usage_gte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
