<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post;

/**
 * item_billing_thresholds_param
 *
 * Define thresholds at which an invoice will be sent, and the subscription advanced to a new billing period. Pass an empty string to remove previously-defined thresholds.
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
