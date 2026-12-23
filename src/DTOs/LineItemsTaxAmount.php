<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxabilityReason2;

final class LineItemsTaxAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxRate $rate;

    public ?TaxabilityReason2 $taxability_reason;

    public ?int $taxable_amount;
}
