<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTaxCalculationsBodyCustomerDetailsTaxIds;
use \StripeSDK\DTOs\V1\Tax\Calculations\Post\CustomerDetails\Address;
use \StripeSDK\Enums\V1\Tax\Calculations\Post\{CustomerDetailsAddressSource, CustomerDetailsTaxabilityOverride};

final class CustomerDetails extends DTO
{
    public Address $address;

    public CustomerDetailsAddressSource $address_source;

    public string $ip_address;

    public PostTaxCalculationsBodyCustomerDetailsTaxIds $tax_ids;

    public CustomerDetailsTaxabilityOverride $taxability_override;
}
