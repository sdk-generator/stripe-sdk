<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettings;

/**
 * end_behavior
 */
final class EndBehaviorDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'missing_payment_method',
    ];

    public \StripeSDK\Enums\MissingPaymentMethodEnum $missing_payment_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'missing_payment_method' => is_string($value) ? $this->missing_payment_method = \StripeSDK\Enums\MissingPaymentMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
