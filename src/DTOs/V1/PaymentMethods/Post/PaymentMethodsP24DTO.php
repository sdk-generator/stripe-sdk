<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

/**
 * param
 *
 * If this is a `p24` PaymentMethod, this hash contains details about the P24 payment method.
 */
final class PaymentMethodsP24DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Bank\DetailsP24Enum $bank;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'bank' => is_string($value) ? $this->bank = \StripeSDK\Enums\Bank\DetailsP24Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
