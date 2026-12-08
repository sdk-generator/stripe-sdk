<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

/**
 * shared_tax_create_param
 *
 * Tax details about the customer.
 */
final class CustomersTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\Post\Tax\IpAddressDTO $ip_address;
    public \StripeSDK\Enums\V1\Customers\Post\Tax\ValidateLocationEnum $validate_location;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'validate_location' => is_string($value) ? $this->validate_location = \StripeSDK\Enums\V1\Customers\Post\Tax\ValidateLocationEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
