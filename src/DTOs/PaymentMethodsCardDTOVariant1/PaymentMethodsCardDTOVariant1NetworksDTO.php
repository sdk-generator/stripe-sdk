<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PaymentMethodsCardDTOVariant1;

/**
 * networks_params
 */
final class PaymentMethodsCardDTOVariant1NetworksDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\PaymentMethodsCardDTOVariant1\Networks\NetworksPreferredEnum $preferred;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preferred' => is_string($value) ? $this->preferred = \StripeSDK\Enums\PaymentMethodsCardDTOVariant1\Networks\NetworksPreferredEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
