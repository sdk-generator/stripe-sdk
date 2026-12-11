<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionCancel;

/**
 * subscription_cancellation_reason_creation_param
 */
final class CancellationReasonDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
        'options',
    ];

    public bool $enabled;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $feedback_options;
    public \StripeSDK\Collections\Feedback\CancellationDetailsEnumArray|\SDKGenerator\Runtime\Clear $options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'feedback_options' => $value === '' ? $this->feedback_options = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->feedback_options = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
