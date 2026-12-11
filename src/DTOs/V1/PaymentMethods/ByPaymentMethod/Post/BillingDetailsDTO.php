<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

/**
 * billing_details_inner_params
 *
 * Billing information associated with the PaymentMethod that may be used or required by particular types of payment methods.
 */
final class BillingDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
        'phone' => [
            'maxLength' => 5000,
        ],
        'tax_id' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsAddressDTO|\SDKGenerator\Runtime\Clear $address;
    public string|\SDKGenerator\Runtime\Clear $email;
    public string|\SDKGenerator\Runtime\Clear $name {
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
    public string $tax_id {
        set {
            $this->assigning('tax_id', $value);
            $this->tax_id = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => $value === '' ? $this->email = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->email = $value : parent::assignMember($name, $value)),
            'name' => $value === '' ? $this->name = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->name = $value : parent::assignMember($name, $value)),
            'phone' => $value === '' ? $this->phone = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->phone = $value : parent::assignMember($name, $value)),
            'tax_id' => is_string($value) ? $this->tax_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
