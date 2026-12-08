<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post;

/**
 * billing_mode
 *
 * Controls how prorations and invoices for subscriptions are calculated and orchestrated.
 */
final class BillingModeDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\BillingMode\ModeFlexibleDTO $flexible;
    public \StripeSDK\Enums\V1\SubscriptionSchedules\Post\BillingMode\ModeTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\SubscriptionSchedules\Post\BillingMode\ModeTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
