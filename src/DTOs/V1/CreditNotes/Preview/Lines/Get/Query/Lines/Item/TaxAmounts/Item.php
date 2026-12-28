<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item\TaxAmounts;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $tax_rate;

    #[Required]
    public int $taxable_amount;
}
