<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Locations\Post;

/**
 * tax_location_address
 *
 * The physical address of the tax location.
 */
final class LocationsAddressDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];

    protected const array VALIDATION = [
        'country' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Tax\Locations\Post\Address\AddressCityDTO $city;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Tax\Locations\Post\Address\AddressLine1DTO $line1;
    public \StripeSDK\DTOs\V1\Tax\Locations\Post\Address\AddressLine2DTO $line2;
    public \StripeSDK\DTOs\V1\Tax\Locations\Post\Address\PostalCodeDTO $postal_code;
    public \StripeSDK\DTOs\V1\Tax\Locations\Post\Address\AddressStateDTO $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
