<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

/**
 * payment_method_data
 *
 * Hash used to generate the PaymentMethod to be used for this Authentication. This is mutually exclusive with the `payment_method` parameter.
 */
final class MethodDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'card',
        'type',
    ];

    public \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\PaymentMethodData\BillingDetailsDTO $billing_details;
    public \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\PaymentMethodData\DataCardDTO $card;
    public \StripeSDK\Enums\Type\FundingDetailsEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\FundingDetailsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
