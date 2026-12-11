<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * customer_update_params
 *
 * Controls what fields on Customer can be updated by the Checkout Session. Can only be provided when `customer` is provided.
 */
final class CustomerUpdateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\DisplayEnum $address;
    public \StripeSDK\Enums\DisplayEnum $name;
    public \StripeSDK\Enums\DisplayEnum $shipping;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => is_string($value) ? $this->address = \StripeSDK\Enums\DisplayEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = \StripeSDK\Enums\DisplayEnum::from($value) : parent::assignMember($name, $value),
            'shipping' => is_string($value) ? $this->shipping = \StripeSDK\Enums\DisplayEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
