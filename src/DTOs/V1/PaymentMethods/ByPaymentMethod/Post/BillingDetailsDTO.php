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
        'tax_id' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsAddressDTO $address;
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsEmailDTO $email;
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsNameDTO $name;
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetails\DetailsPhoneDTO $phone;
    public string $tax_id {
        set {
            $this->assigning('tax_id', $value);
            $this->tax_id = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tax_id' => is_string($value) ? $this->tax_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
