<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetCreditNotesPreviewLinesQueryLinesItemTaxAmountsItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $tax_rate;

    #[Required]
    public int $taxable_amount;
}
