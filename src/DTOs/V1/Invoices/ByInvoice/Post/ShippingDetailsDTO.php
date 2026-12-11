<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

/**
 * recipient_shipping_with_optional_fields_address
 *
 * Shipping details for the invoice. The Invoice PDF will use the `shipping_details` value if it is set, otherwise the PDF will render the shipping address from the customer.
 */
final class ShippingDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'address',
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
        'phone' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingDetails\DetailsAddressDTO $address;
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $phone {
        set {
            $this->assigning('phone', $value);
            $this->phone = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'phone' => $value === '' ? $this->phone = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->phone = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
