<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

/**
 * shared_tax_update_param
 *
 * Tax details about the customer.
 */
final class ByCustomerTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public string|\SDKGenerator\Runtime\Clear $ip_address;
    public \StripeSDK\Enums\ValidateLocation\CustomerTaxEnum $validate_location;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ip_address' => $value === '' ? $this->ip_address = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->ip_address = $value : parent::assignMember($name, $value)),
            'validate_location' => is_string($value) ? $this->validate_location = \StripeSDK\Enums\ValidateLocation\CustomerTaxEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
