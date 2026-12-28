<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Tax\Calculations\Post\CustomerDetails\TaxIds;
use \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address;
use \StripeSDK\Enums\{
    TaxProductResourceCustomerDetailsAddressSource, TaxProductResourceCustomerDetailsTaxabilityOverride
};

final class CustomerDetails extends DTO
{
    public Address $address;

    public TaxProductResourceCustomerDetailsAddressSource $address_source;

    public string $ip_address;

    public TaxIds $tax_ids;

    public TaxProductResourceCustomerDetailsTaxabilityOverride $taxability_override;
}
