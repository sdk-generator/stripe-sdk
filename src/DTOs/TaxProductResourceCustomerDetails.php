<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductResourceCustomerDetailsTaxIds;
use \StripeSDK\Enums\{AddressSource, TaxabilityOverride};

final class TaxProductResourceCustomerDetails extends DTO
{
    public ?TaxProductResourcePostalAddress $address;

    public ?AddressSource $address_source;

    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    #[Required]
    public TaxProductResourceCustomerDetailsTaxIds $tax_ids;

    #[Required]
    public TaxabilityOverride $taxability_override;
}
