<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

/**
 * billing_thresholds_param
 *
 * Define thresholds at which an invoice will be sent, and the subscription advanced to a new billing period. When updating, pass an empty string to remove previously-defined thresholds.
 */
final class BillingThresholdsDTO extends \SDKGenerator\Runtime\DTO
{
    public int $amount_gte;
    public bool $reset_billing_cycle_anchor;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount_gte' => is_int($value) ? $this->amount_gte = $value : parent::assignMember($name, $value),
            'reset_billing_cycle_anchor' => is_bool($value) ? $this->reset_billing_cycle_anchor = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
