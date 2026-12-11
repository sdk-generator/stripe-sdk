<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

/**
 * customer_details_param
 *
 * Details about the customer you want to invoice or overrides for an existing customer. If `automatic_tax` is enabled then one of `customer`, `customer_details`, `subscription`, or `schedule` must be set.
 */
final class CustomerDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\DetailsAddressDTO|\SDKGenerator\Runtime\Clear $address;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\DetailsShippingDTO|\SDKGenerator\Runtime\Clear $shipping;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\DetailsTaxDTO $tax;
    public \StripeSDK\Enums\TaxExempt\V1CustomersEnum $tax_exempt;
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIdsArray $tax_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tax_exempt' => is_string($value) ? $this->tax_exempt = \StripeSDK\Enums\TaxExempt\V1CustomersEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
