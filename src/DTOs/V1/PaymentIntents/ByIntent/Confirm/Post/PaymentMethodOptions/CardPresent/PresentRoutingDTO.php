<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent;

/**
 * routing_payment_method_options_param
 */
final class PresentRoutingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\RequestedPriorityEnum $requested_priority;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requested_priority' => is_string($value) ? $this->requested_priority = \StripeSDK\Enums\RequestedPriorityEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
