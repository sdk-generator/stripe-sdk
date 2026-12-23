<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTaxCalculationsBodyCustomerDetailsTaxIds;
use \StripeSDK\Enums\{AddressSource, TaxabilityOverride};

final class PostTaxCalculationsBodyCustomerDetails extends DTO
{
    public PostTaxCalculationsBodyCustomerDetailsAddress $address;

    public AddressSource $address_source;

    public string $ip_address;

    public PostTaxCalculationsBodyCustomerDetailsTaxIds $tax_ids;

    public TaxabilityOverride $taxability_override;
}
