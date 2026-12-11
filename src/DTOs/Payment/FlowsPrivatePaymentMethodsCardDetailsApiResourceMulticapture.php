<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

/**
 * PaymentFlowsPrivatePaymentMethodsCardDetailsAPIResourceMulticapture
 */
final class FlowsPrivatePaymentMethodsCardDetailsApiResourceMulticapture extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'status',
    ];

    /**
     * Indicates whether or not multiple captures are supported.
     */
    public \StripeSDK\Enums\Status\IncrementalAuthorizationEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \StripeSDK\Enums\Status\IncrementalAuthorizationEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
