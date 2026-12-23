<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\LineItemsTaxAmountTaxabilityReason;

final class LineItemsTaxAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxRate $rate;

    public ?LineItemsTaxAmountTaxabilityReason $taxability_reason;

    public ?int $taxable_amount;
}
