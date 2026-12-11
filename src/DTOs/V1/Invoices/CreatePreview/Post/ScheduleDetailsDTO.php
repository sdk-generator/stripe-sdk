<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

/**
 * schedule_details_params
 *
 * The schedule creation or modification params to apply as a preview. Cannot be used with `subscription` or `subscription_` prefixed fields.
 */
final class ScheduleDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\BillingModeDTO $billing_mode;
    public \StripeSDK\Enums\EndBehavior\ScheduleDetailsEnum $end_behavior;
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\DetailsPhasesArray $phases;
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum $proration_behavior;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'end_behavior' => is_string($value) ? $this->end_behavior = \StripeSDK\Enums\EndBehavior\ScheduleDetailsEnum::from($value) : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
