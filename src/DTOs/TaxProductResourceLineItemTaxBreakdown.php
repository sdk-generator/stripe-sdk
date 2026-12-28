<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{LineItemsTaxAmountTaxabilityReason, TaxProductResourceLineItemTaxBreakdownSourcing};

final class TaxProductResourceLineItemTaxBreakdown extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxProductResourceJurisdiction $jurisdiction;

    #[Required]
    public TaxProductResourceLineItemTaxBreakdownSourcing $sourcing;

    public ?TaxProductResourceLineItemTaxRateDetails $tax_rate_details;

    #[Required]
    public LineItemsTaxAmountTaxabilityReason $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
