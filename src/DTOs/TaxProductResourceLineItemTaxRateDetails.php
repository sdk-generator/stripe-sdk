<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductResourceLineItemTaxRateDetailsTaxType;

final class TaxProductResourceLineItemTaxRateDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Required, Length(max: 5000)]
    public string $percentage_decimal;

    #[Required]
    public TaxProductResourceLineItemTaxRateDetailsTaxType $tax_type;
}
