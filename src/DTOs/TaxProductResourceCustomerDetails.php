<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductResourceCustomerDetailsResourceTaxIdArray;
use \StripeSDK\Enums\{
    TaxProductResourceCustomerDetailsAddressSource, TaxProductResourceCustomerDetailsTaxabilityOverride
};

final class TaxProductResourceCustomerDetails extends DTO
{
    public ?TaxProductResourcePostalAddress $address;

    public ?TaxProductResourceCustomerDetailsAddressSource $address_source;

    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    #[Required]
    public TaxProductResourceCustomerDetailsResourceTaxIdArray $tax_ids;

    #[Required]
    public TaxProductResourceCustomerDetailsTaxabilityOverride $taxability_override;
}
