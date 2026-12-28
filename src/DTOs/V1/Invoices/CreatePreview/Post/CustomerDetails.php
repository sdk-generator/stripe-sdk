<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIds;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\Tax;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\Address\Option1;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\Shipping\Option1 as ShippingOption1;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\CustomerDetailsTaxExempt;

final class CustomerDetails extends DTO
{
    public string|Option1 $address;

    public string|ShippingOption1 $shipping;

    public Tax $tax;

    public CustomerDetailsTaxExempt $tax_exempt;

    public TaxIds $tax_ids;
}
