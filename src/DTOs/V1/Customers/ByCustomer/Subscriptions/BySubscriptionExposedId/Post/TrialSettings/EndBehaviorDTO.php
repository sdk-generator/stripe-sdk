<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TrialSettings;

/**
 * end_behavior
 */
final class EndBehaviorDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\BillingCycleAnchor\SubscriptionUpdateEnum $billing_cycle_anchor;
    public \StripeSDK\Enums\MissingPaymentMethodEnum $missing_payment_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\BillingCycleAnchor\SubscriptionUpdateEnum::from($value) : parent::assignMember($name, $value),
            'missing_payment_method' => is_string($value) ? $this->missing_payment_method = \StripeSDK\Enums\MissingPaymentMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
