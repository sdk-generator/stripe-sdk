<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{TaxProductResourceLineItemTaxRateDetailsTaxType, TaxProductResourceTaxRateDetailsRateType};

final class TaxProductResourceTaxRateDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?TaxRateFlatAmount $flat_amount;

    #[Required, Length(max: 5000)]
    public string $percentage_decimal;

    public ?TaxProductResourceTaxRateDetailsRateType $rate_type;

    #[Length(max: 5000), NullableField]
    public ?string $state;

    public ?TaxProductResourceLineItemTaxRateDetailsTaxType $tax_type;
}
