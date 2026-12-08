<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails;

/**
 * postal_address
 */
final class DetailsAddressDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];

    protected const array VALIDATION = [
        'country' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address\AddressCityDTO $city;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address\AddressLine1DTO $line1;
    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address\AddressLine2DTO $line2;
    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address\PostalCodeDTO $postal_code;
    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address\AddressStateDTO $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
