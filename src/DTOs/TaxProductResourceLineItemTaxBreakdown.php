<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    TaxProductResourceLineItemTaxBreakdownSourcing, TaxProductResourceLineItemTaxBreakdownTaxabilityReason
};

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
    public TaxProductResourceLineItemTaxBreakdownTaxabilityReason $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
