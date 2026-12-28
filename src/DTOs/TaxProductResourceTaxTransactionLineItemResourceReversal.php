<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TaxProductResourceTaxTransactionLineItemResourceReversal extends DTO
{
    #[Required, Length(max: 5000)]
    public string $original_line_item;
}
