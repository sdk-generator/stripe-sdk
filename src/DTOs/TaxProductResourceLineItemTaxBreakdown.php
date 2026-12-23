<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Sourcing, TaxabilityReason2};

final class TaxProductResourceLineItemTaxBreakdown extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxProductResourceJurisdiction $jurisdiction;

    #[Required]
    public Sourcing $sourcing;

    public ?TaxProductResourceLineItemTaxRateDetails $tax_rate_details;

    #[Required]
    public TaxabilityReason2 $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
