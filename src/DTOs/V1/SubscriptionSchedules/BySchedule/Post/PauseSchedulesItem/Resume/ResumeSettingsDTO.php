<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Resume;

/**
 * resume_settings_params
 */
final class ResumeSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\BillingCycleAnchor\ResumeSettingsEnum $billing_cycle_anchor;
    public \StripeSDK\Enums\PaymentBehavior\ResumeSettingsEnum $payment_behavior;
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum $proration_behavior;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\BillingCycleAnchor\ResumeSettingsEnum::from($value) : parent::assignMember($name, $value),
            'payment_behavior' => is_string($value) ? $this->payment_behavior = \StripeSDK\Enums\PaymentBehavior\ResumeSettingsEnum::from($value) : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
