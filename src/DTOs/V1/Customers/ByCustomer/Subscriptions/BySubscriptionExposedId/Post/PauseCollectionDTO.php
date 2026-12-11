<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

/**
 * pause_collection_param
 *
 * If specified, payment collection for this subscription will be paused. Note that the subscription status will be unchanged and will not be updated to `paused`. Learn more about [pausing collection](https://docs.stripe.com/billing/subscriptions/pause-payment).
 */
final class PauseCollectionDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'behavior',
    ];

    public \StripeSDK\Enums\Behavior\PauseCollectionEnum $behavior;
    /**
     * Format: unix-time
     */
    public int $resumes_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'behavior' => is_string($value) ? $this->behavior = \StripeSDK\Enums\Behavior\PauseCollectionEnum::from($value) : parent::assignMember($name, $value),
            'resumes_at' => is_int($value) ? $this->resumes_at = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
