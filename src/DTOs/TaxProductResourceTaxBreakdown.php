<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductResourceTaxBreakdownTaxabilityReason;

final class TaxProductResourceTaxBreakdown extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public bool $inclusive;

    #[Required]
    public TaxProductResourceTaxRateDetails $tax_rate_details;

    #[Required]
    public TaxProductResourceTaxBreakdownTaxabilityReason $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
