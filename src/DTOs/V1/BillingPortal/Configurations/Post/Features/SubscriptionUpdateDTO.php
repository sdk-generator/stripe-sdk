<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features;

/**
 * subscription_update_creation_param
 */
final class SubscriptionUpdateDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public \StripeSDK\Enums\BillingCycleAnchor\SubscriptionUpdateEnum $billing_cycle_anchor;
    public \StripeSDK\Collections\DefaultAllowedUpdatesEnumArray|\SDKGenerator\Runtime\Clear $default_allowed_updates;
    public bool $enabled;
    public \StripeSDK\Collections\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\UpdateProductsArray|\SDKGenerator\Runtime\Clear $products;
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum $proration_behavior;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\PeriodEndDTO $schedule_at_period_end;
    public \StripeSDK\Enums\TrialUpdateBehaviorEnum $trial_update_behavior;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\BillingCycleAnchor\SubscriptionUpdateEnum::from($value) : parent::assignMember($name, $value),
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum::from($value) : parent::assignMember($name, $value),
            'trial_update_behavior' => is_string($value) ? $this->trial_update_behavior = \StripeSDK\Enums\TrialUpdateBehaviorEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
