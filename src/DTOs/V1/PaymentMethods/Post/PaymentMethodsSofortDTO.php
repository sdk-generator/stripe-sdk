<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

/**
 * param
 *
 * If this is a `sofort` PaymentMethod, this hash contains details about the SOFORT payment method.
 */
final class PaymentMethodsSofortDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];

    public \StripeSDK\Enums\Country\DataSofortEnum $country;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = \StripeSDK\Enums\Country\DataSofortEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
